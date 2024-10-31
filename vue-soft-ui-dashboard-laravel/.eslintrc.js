module.exports = {
  root: true, // Define que esta é a configuração raiz para ESLint
  env: {
    browser: true, // Define o ambiente do navegador
    es2021: true, // Habilita suporte ao ES2021
    node: true, // Habilita suporte a código Node.js
  },
  extends: [
    'plugin:vue/vue3-recommended', // Regras recomendadas para Vue 3
    'eslint:recommended', // Regras recomendadas do ESLint
    'plugin:prettier/recommended', // Integração do Prettier com ESLint
  ],
  parserOptions: {
    ecmaVersion: 2021, // Define o ECMAScript mais recente
    parser: '@babel/eslint-parser', // Usa o Babel ESLint parser para compatibilidade com o Babel
    sourceType: 'module', // Permite o uso de import/export
  },
  plugins: [
    'vue', // Suporte ao Vue
    'prettier', // Integração com Prettier
  ],
  rules: {
    'prettier/prettier': 'off', // Regras Prettier (como uso de aspas simples)
    'vue/no-mutating-props': 'off', // Exemplo de regra Vue (desativada)
    'vue/no-reserved-component-names': 'off',
    'no-console': process.env.NODE_ENV === 'production' ? 'warn' : 'off', // Permite console.log em dev, mas não em produção
    'no-debugger': process.env.NODE_ENV === 'production' ? 'warn' : 'off', // Permite debugger apenas em dev
  },
  overrides: [
    {
      files: ['**/*.vue'], // Aplica essas regras apenas para arquivos Vue
      rules: {
        'vue/multi-word-component-names': 'off', // Desativa a regra de nomes de componentes com mais de uma palavra
      },
    },
  ],
};
