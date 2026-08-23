# Promoção de Aniversário - Madeira e Cia Ltda.

O projeto consiste em um formulário web integrado a um script em PHP que calcula descontos progressivos de acordo com a forma de pagamento selecionada.

---

## 🚀 Funcionalidades

- **Formulário Web Responsivo:** Desenvolvido com HTML e estilizado utilizando a biblioteca **W3.CSS**.
- **Cálculo de Descontos Dinâmico (PHP):**
  - **Depósito:** 10% de desconto.
  - **Boleto:** 8% de desconto.
  - **Cartão de Crédito:** Sem desconto (0%).
- **Formatador Monetário:** Apresentação de valores formatados no padrão brasileiro (`R$ X.XXX,XX`).
- **Validação:** Tratamento de entradas do usuário para campos numéricos e seleção de opções.

---

## 🛠️ Tecnologias Utilizadas

- **HTML5**
- **CSS3 / W3.CSS**
- **PHP 8**

---

## 🧠 Desenvolvimento Lógico do Código

O desenvolvimento deste projeto foi estruturado em três etapas principais de raciocínio lógico:

1. **Estruturação do Formulário e Validação dos Dados:**
   A interface foi desenvolvida em HTML5 com estilo W3.CSS. Para garantir a integridade dos dados enviados via método `POST`, foram aplicados os atributos `required` nos campos obrigatórios e `step="0.01"` no input monetário, permitindo a correta captura de centavos.

2. **Processamento e Aplicação das Regras de Negócio:**
   No lado do servidor (`PHP`), a lógica de escolha foi estruturada através de desvios condicionais (`if/elseif/else`) baseados na variável `$formaPagamento`:
   - Para **Depósito**, aplica-se o fator de `0.10` (10% de desconto).
   - Para **Boleto**, aplica-se o fator de `0.08` (8% de desconto).
   - Para **Cartão de Crédito**, o desconto permanece zerado (`0`).

3. **Cálculo do Valor Final e Formatação de Saída:**
   Após a definição da taxa de desconto, o sistema calcula o valor final da compra subtraindo o desconto do valor original (`$valorCompra - $desconto`). Por fim, todos os valores numéricos são processados pela função `number_format()`, garantindo que a resposta exibida ao usuário siga o padrão monetário brasileiro (com duas casas decimais, vírgula e ponto).
