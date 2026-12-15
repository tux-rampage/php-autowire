import { defineConfig } from 'astro/config';
import starlight from '@astrojs/starlight';

export default defineConfig({
  srcDir: '.',
  publicDir: './public',
  outDir: './site',
  site: 'https://tux-rampage.github.io',
  base: process.env.DOCS_BASE ?? '/php-autowire',
  integrations: [
    starlight({
      title: 'PHP Autowire',
      sidebar: [
        {
          label: 'Guide',
          items: [
            { label: 'Getting started', slug: 'getting-started' },
            { label: 'Containers and object lifetime', slug: 'containers' },
            { label: 'Constructor arguments', slug: 'constructor-arguments' },
            { label: 'Type preferences and attributes', slug: 'attributes' },
            { label: 'Configuration', slug: 'configuration' },
            { label: 'Current limitations', slug: 'limitations' },
            { label: 'Building and publishing', slug: 'publishing' },
          ],
        },
      ],
    }),
  ],
});
