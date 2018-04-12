import commonjs from 'rollup-plugin-commonjs';
import nodeResolve from 'rollup-plugin-node-resolve';
import builtins from 'rollup-plugin-node-builtins';
import globals from 'rollup-plugin-node-globals';

export default [{
  input: 'index.js',
  output: {
    file: 'server-rollup.js',
    format: 'cjs'
  },
  plugins: [
    globals(),
    builtins(),
    nodeResolve({
      jsnext: true,
      main: true
    }),
    commonjs()
  ]
}]