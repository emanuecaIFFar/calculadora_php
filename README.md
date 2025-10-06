# Calculadora PHP Simples

Projeto para iniciantes: uma calculadora web que realiza **adição, subtração, multiplicação e divisão** usando **HTML + PHP procedural**.

## Arquivos

- `calculadora.php` — página com o formulário.
- `recebe.php` — recebe os dados via `POST`, executa a operação e exibe o resultado.
- `style.css` — estilos simples (opcional, mas já incluído).

## Como rodar

1. Coloque os arquivos em uma pasta dentro do seu servidor PHP (ex.: `htdocs/calculadora` no XAMPP).
2. Inicie o Apache (XAMPP) e acesse: `http://localhost/calculadora/calculadora.php`.
3. Preencha os campos, escolha a operação e clique **Calcular**.

### Notas
- Aceita números com **vírgula** ou **ponto** como separador decimal.
- Impede **divisão por zero** e exibe mensagens de erro amigáveis.
