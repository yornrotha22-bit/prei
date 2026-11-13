import typography from '@tailwindcss/typography';

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/View/Components/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        forest: { DEFAULT: "#1F4D3A", light: "#2E7D5B", dark: "#12302A" },
        lake:   { DEFAULT: "#2B7A9B", light: "#5FB0CF" },
        stone:  { DEFAULT: "#8B6F47", sand: "#F4EDE1" },
        gold:   "#C9A24B",
        ink:    "#1B1F1D",
        mist:   "#F8FAF9",
      },
      fontFamily: {
        khmer: ["Kantumruy Pro", "sans-serif"],
        serif: ["Playfair Display", "serif"],
      },
    },
  },
  plugins: [typography],
};
