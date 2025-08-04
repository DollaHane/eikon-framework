import { build } from "esbuild";
import path from "path";
import { fileURLToPath } from "url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));

const entry = path.resolve(__dirname, `src/Components/Resources/index.tsx`);
const outfile = path.resolve(__dirname, `build-react/index.js`);


await build({
  entryPoints: [entry],
  outfile,
  bundle: true,
  minify: true,
  format: "iife",
  globalName: `EikonPlugin_index`,
  sourcemap: false,
  jsx: "automatic",
  target: ["es2017"],
  platform: "browser",
});

// Run watch:
// npx esbuild src/Components/Resources/index.tsx --bundle --outfile=build-react/index.js --watch 