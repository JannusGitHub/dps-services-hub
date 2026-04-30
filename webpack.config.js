const path = require("path");
const webpack = require("webpack"); // Make sure to import webpack
const MiniCssExtractPlugin = require("mini-css-extract-plugin");
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin");

module.exports = (env, argv) => {
  const isProduction = argv.mode === "production";

  return {
    mode: isProduction ? "production" : "development", // Set the mode dynamically
    devtool: false,
    entry: "./src/script.js",
    output: {
      filename: isProduction ? "bundle.min.js" : "bundle.js", // Name the files accordingly
      path: path.resolve(__dirname, "dist"),
    },
    module: {
      rules: [
        {
          test: /\.css$/,
          use: [
            isProduction ? MiniCssExtractPlugin.loader : "style-loader", // Load CSS differently
            "css-loader",
          ],
        },
      ],
    },
    plugins: [
      new MiniCssExtractPlugin({
        filename: isProduction ? "styles.min.css" : "styles.css", // Separate file names for prod/dev
      }),
      new webpack.ProvidePlugin({
        $: 'jquery',
        jQuery: 'jquery',
      }),
    ],
    optimization: {
      minimize: isProduction, // Only minify in production
      minimizer: isProduction ? [new CssMinimizerPlugin()] : [], // Minify CSS only in production
    },
  };
};
