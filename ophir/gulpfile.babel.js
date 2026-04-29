import {series, parallel} from 'gulp';
import gulp from 'gulp';
import path from 'path';
import data from 'gulp-data';
import twig from 'gulp-twig';
import notify from 'gulp-notify';
import prefix from 'gulp-autoprefixer';
const sass = require('gulp-sass')(require('sass'));
import plumber from 'gulp-plumber';
import concat from 'gulp-concat';
import sourcemaps from 'gulp-sourcemaps';
import browserSync from 'browser-sync';
import fs from 'fs';
import source from 'vinyl-source-stream';
import buffer from 'vinyl-buffer';
import rollup from '@rollup/stream';
import header from 'gulp-header';
import gutil from 'gulp-util';
import uglify from 'gulp-uglify-es';

// *Optional* Depends on what JS features you want vs what browsers you need to support
// *Not needed* for basic ES6 module import syntax support
var babel = require('@rollup/plugin-babel');

// Add support for require() syntax
var commonJS = require('@rollup/plugin-commonjs');

// Add support for importing from node_modules folder like import x from 'module-name'
var nodeResolve = require('@rollup/plugin-node-resolve');

var dirBuild = './build/';

var paths = {
    build: dirBuild,
    assets: './assets/',
    sass: './scss/app/',
    sass_vendor: './scss/vendors/',
    scripts_vendor: './scripts/vendors/',
    scripts: './scripts/',
    build_css: dirBuild + 'assets/css/',
    build_js: dirBuild + 'assets/js/',
    data: './data/',
};

var onError = function (err) {
    notify.onError({
        title: 'Gulp',
        subtitle: 'Failure!',
        message: 'Error: <%= error.message %>',
        sound: 'Basso',
    })(err);
    this.emit('end');
};

var assets = [
    paths.assets + 'fonts*/**/*',
    paths.assets + 'images*/**/*',
    paths.assets + 'lottie*/**/*',
];

var buildDate = gutil.date(undefined, 'dd-mm-yyyy HH:MM:ss');

// Create browser-sync
browserSync.create();

/**
 * Copy assets
 */
function copyAssets() {
    return gulp.src(assets).pipe(gulp.dest(paths.build + 'assets'));
}

/**
 * Compile .twig files and pass data from json file
 * matching file name. index.twig - index.twig.json into HTMLs
 */
export function buildTwig(done) {
    gulp.src(['./templates/*.twig'])
        // Stay live and reload on error
        .pipe(
            plumber({
                handleError: onError,
            }),
        )
        .pipe(
            data(function (file) {
                return JSON.parse(
                    fs.readFileSync(
                        paths.data + path.basename(file.path) + '.json',
                    ),
                );
            }),
        )
        .pipe(twig())
        .on('error', onError)
        .pipe(gulp.dest(paths.build));
    done();
}

/**
 * Compile .js files into build js directory
 */
export function buildScripts(done) {
    rollup({
        // Point to the entry file
        input: './scripts/app/scripts.js',

        // Apply plugins
        plugins: [babel(), nodeResolve(), commonJS()],

        // Note: these options are placed at the root level in older versions of Rollup
        output: {
            // Output bundle is intended for use in browsers
            // (iife = "Immediately Invoked Function Expression")
            format: 'iife',

            // Show source code when debugging in browser
            sourcemap: true,
        },
    })
        // Name of the output file.
        .pipe(source('bundle.min.js'))
        .pipe(buffer())
        .pipe(
            uglify({
                // https://github.com/mishoo/UglifyJS#mangle-options
                mangle: {
                    toplevel: true,
                },
                // https://github.com/mishoo/UglifyJS#compress-options
                compress: {
                    drop_console: false,
                },
                // https://github.com/mishoo/UglifyJS#output-options
                output: {
                    beautify: false,
                    comments: false,
                    preamble:
                        '/* KNQ Innovation - @build-date:' + buildDate + ' */',
                },
            }),
        )

        // The use of sourcemaps here might not be necessary,
        // Gulp 4 has some native sourcemap support built in
        .pipe(sourcemaps.init({loadMaps: true}))
        .pipe(sourcemaps.write('.'))
        .pipe(gulp.dest(paths.build_js));
    done();
}

/**
 * Compile .scss files into build css directory With autoprefixer no
 * need for vendor prefixes then live reload the browser.
 */
export function buildSass(done) {
    gulp.src(paths.sass + 'styles.scss')
        .pipe(sourcemaps.init())
        // Stay live and reload on error
        .pipe(
            plumber({
                handleError: onError,
            }),
        )
        .pipe(concat('styles.min.css'))
        .pipe(
            sass({
                includePaths: [paths.sass],
                outputStyle: 'compressed',
            }).on('error', onError),
        )
        .pipe(
            prefix(
                [
                    'last 15 versions',
                    '> 1%',
                    'iOS >= 9',
                    'Safari >= 9',
                    'Android >= 4.4',
                    'Opera >= 30',
                ],
                {
                    cascade: true,
                },
            ),
        )
        .pipe(header('/* KNQ Innovation - @build-date:' + buildDate + ' */'))
        .pipe(sourcemaps.write('.'))
        .pipe(gulp.dest(paths.build_css));
    done();
}

/**
 * Build Source
 */
const building = parallel(copyAssets, buildTwig, buildSass, buildScripts);

/**
 * Build Prod Source
 */
const buildingProd = parallel(copyAssets, buildSass, buildScripts);

/**
 * Wait for twig, js and sass tasks, then launch the browser-sync Server
 */
function SyncToBrowser() {
    browserSync({
        proxy: process.env.WP_LOCAL_URL || 'https://ophir-2024.local',
        notify: false,
        open: false,
        https: true,
    });
}

// BrowserSync reload
export function browserReload(done) {
    browserSync.reload();
    done();
}

/**
 * Watch scss files for changes & recompile
 * Watch .twig files run twig-rebuild then reload BrowserSync
 */
export function watchSource() {
    gulp.watch('gulpfile.babel.js').on('change', () => process.exit(0));
    gulp.watch(paths.scripts + '**/*.js', series(buildScripts, browserReload));
    gulp.watch(paths.sass + '**/*.scss', series(buildSass, browserReload));
    gulp.watch(
        ['templates/**/*.twig', 'data/**/*.twig.json'],
        {cwd: './'},
        series(buildTwig, browserReload),
    );
    series(copyAssets, browserReload);
}

exports.default = series(building);
exports.watch   = series(building, parallel(watchSource, SyncToBrowser));
exports.build   = series(building);
exports.prod    = series(buildingProd);
