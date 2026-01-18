const { defineConfig } = require('@vue/cli-service')
module.exports = defineConfig({
  transpileDependencies: true,
  devServer: {
    proxy: {
      '/backend': {
        target: 'http://localhost/ReverMedicalCenter/', // I-adjust ito kung iba ang XAMPP setup mo
        changeOrigin: true,
      },
    },
  },
})