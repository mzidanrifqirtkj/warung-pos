const { default = {} } = module.exports

module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.css',
    './storage/framework/**',
    './resources/views/**',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
  safelist: [
    'bg-gray-50',
    'text-gray-900',
    'bg-white',
    'rounded',
    'p-4',
    'shadow-sm',
    'hover:bg-indigo-700',
    'font-medium',
  ],
}