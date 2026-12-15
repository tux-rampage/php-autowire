---
title: Building and publishing
---

The Markdown pages in `docs/content/docs/` are the source for this Starlight
site. From the repository root, enter the documentation project directory.
With Node.js 22.23.4 or later and npm:

```sh
cd docs
npm ci
npm run docs:dev
```

The development server prints a URL for local preview. To generate static HTML:

```sh
npm run docs:build
```

The generated site is in `docs/site/` (or `site/` from the documentation
directory). Run `npm run docs:preview` there to serve the build locally. The
default base path is `/php-autowire/`, matching this
repository's GitHub Pages project URL. Set `DOCS_BASE=/` when building for the
root of a domain, or set it to another deployment path:

```sh
DOCS_BASE=/ npm run docs:build
```

To publish to GitHub Pages, configure a deployment that uploads the contents of
`docs/site/` and set the repository's **Settings → Pages** source appropriately.
See Astro's [GitHub Pages deployment guide](https://docs.astro.build/en/guides/deploy/github/)
for an example GitHub Actions workflow and its required permissions. No
deployment workflow is included in this repository.
