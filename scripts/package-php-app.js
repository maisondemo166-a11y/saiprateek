const { cpSync, existsSync } = require('node:fs');
const { resolve } = require('node:path');

const projectRoot = resolve(__dirname, '..');
const outputDirectory = resolve(projectRoot, 'dist');
const files = [
  '.htaccess',
  'index.php',
  'router.php',
];
const directories = [
  'backend',
  'config',
  'includes',
  'public',
  'src/images',
  'views',
];

for (const path of files) {
  cpSync(resolve(projectRoot, path), resolve(outputDirectory, path));
}

for (const path of directories) {
  const source = resolve(projectRoot, path);

  if (!existsSync(source)) {
    throw new Error(`Required PHP app directory is missing: ${path}`);
  }

  cpSync(source, resolve(outputDirectory, path), { recursive: true });
}
