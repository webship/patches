<?php

namespace Webship\Patches\Resolver;

use cweagans\Composer\Patch;
use cweagans\Composer\PatchCollection;
use cweagans\Composer\Resolver\ResolverBase;
use Composer\Semver\Semver;

/**
 * Replacement Dependencies resolver with:
 *  - Wildcard support in ignore-dependency-patches (fnmatch).
 *  - Allowlist via allowed-dependency-patches (default: webship/patches + webship/drupal-patches).
 *  - patches-ignore semantics from composer-patches v1.
 *  - patches-version-constraints: a dependency can limit a patch to the
 *    versions of the patched package it fits.
 *
 * Config (root composer.json):
 *   extra.composer-patches.ignore-dependency-patches: ["drupal/*", ...]
 *   extra.composer-patches.allowed-dependency-patches: ["webship/patches", "webship/drupal-patches"]
 *   extra.patches-ignore: { "<source-pkg>": { "<target-pkg>": ["<url>", ...] } }
 *
 * Config (the dependency's composer.json, next to its extra.patches):
 *   extra.patches-version-constraints: { "<target-pkg>": { "<url>": "<constraint>" } }
 */
class FilteredDependencies extends ResolverBase
{
    public function resolve(PatchCollection $collection): void
    {
        $locker = $this->composer->getLocker();
        if (!$locker->isLocked()) {
            $this->io->write('  - <info>Composer lock file does not exist.</info>');
            $this->io->write('  - <info>Patches defined in dependencies will not be resolved.</info>');
            return;
        }

        $this->io->write('  - <info>Resolving patches from dependencies (patches filter).</info>');

        $rootExtra = $this->composer->getPackage()->getExtra();
        $cp = $rootExtra['composer-patches'] ?? [];
        $ignored = (array) ($cp['ignore-dependency-patches'] ?? []);
        $allowed = (array) ($cp['allowed-dependency-patches'] ?? \Webship\Patches\Plugin\PatchesPlugin::DEFAULT_ALLOWED_DEPENDENCY_PATCHES);
        $patchesIgnore = (array) ($rootExtra['patches-ignore'] ?? []);

        $lockdata = $locker->getLockData();
        // webship/patches can be a dev dependency, as in the CI of a module
        // that requires it only to test with its patches.
        $packages = array_merge($lockdata['packages'] ?? [], $lockdata['packages-dev'] ?? []);
        $versions = [];
        foreach ($packages as $p) {
            $versions[$p['name']] = $p['version'];
        }
        foreach ($packages as $p) {
            $name = $p['name'];

            if (!$this->matchesAny($name, $allowed)) {
                continue;
            }
            if ($this->matchesAny($name, $ignored)) {
                continue;
            }
            if (empty($p['extra']['patches'])) {
                continue;
            }

            $patches = $p['extra']['patches'];
            if (isset($patchesIgnore[$name])) {
                foreach ($patchesIgnore[$name] as $targetPkg => $urls) {
                    if (!isset($patches[$targetPkg])) {
                        continue;
                    }
                    $patches[$targetPkg] = array_filter(
                        $patches[$targetPkg],
                        fn($url) => !in_array($url, (array) $urls, true)
                    );
                    if (empty($patches[$targetPkg])) {
                        unset($patches[$targetPkg]);
                    }
                }
            }

            $constraints = (array) ($p['extra']['patches-version-constraints'] ?? []);
            foreach ($this->findPatchesInJson($patches) as $package => $patchObjs) {
                foreach ($patchObjs as $patch) {
                    /** @var Patch $patch */
                    $constraint = $constraints[$package][$patch->url] ?? null;
                    if ($constraint !== null && isset($versions[$package]) && !Semver::satisfies($versions[$package], $constraint)) {
                        $this->io->write(sprintf(
                            '  - <info>Skipping %s for %s %s: it is for %s.</info>',
                            $patch->description,
                            $package,
                            $versions[$package],
                            $constraint
                        ));
                        continue;
                    }
                    $patch->extra['provenance'] = "dependency:" . $package;
                    $collection->addPatch($patch);
                }
            }
        }
    }

    private function matchesAny(string $name, array $patterns): bool
    {
        foreach ($patterns as $pattern) {
            if (fnmatch($pattern, $name)) {
                return true;
            }
        }
        return false;
    }
}
