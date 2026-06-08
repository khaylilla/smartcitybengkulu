/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.jsx",
    "./resources/**/*.tsx",
  ],
  darkMode: 'class', // Agar fitur Dark Mode kita tadi berfungsi
  theme: {
    extend: {
      colors: {
        // Tambahkan warna custom jika perlu
        'navy-custom': '#0A1B3D',
        'navy-darker': '#031029',
      },
    },
  },
  plugins: [],
}