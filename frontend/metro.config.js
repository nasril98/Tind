// Compatibility metro.config.js
// Uses the installed @expo/metro-config to generate a Metro config compatible
// with the current Expo SDK. This helps avoid runtime errors like
// "ExpoMetroConfig.loadAsync is not a function" when toolchains call older APIs.

let getDefaultConfig;
try {
  // Prefer the public entry which exports getDefaultConfig
  const expoMetro = require('@expo/metro-config');
  getDefaultConfig = expoMetro.getDefaultConfig || expoMetro.ExpoMetroConfig?.getDefaultConfig;
} catch (e) {
  // Fallback to the built file if resolution differs across versions
  try {
    const expoMetroBuild = require('@expo/metro-config/build/ExpoMetroConfig');
    getDefaultConfig = expoMetroBuild.getDefaultConfig;
  } catch (err) {
    console.error('Could not load @expo/metro-config. Please ensure it is installed.');
    throw err;
  }
}

if (!getDefaultConfig) {
  throw new Error('getDefaultConfig not found on @expo/metro-config');
}

// Export the generated Metro configuration for the project
module.exports = getDefaultConfig(__dirname);
