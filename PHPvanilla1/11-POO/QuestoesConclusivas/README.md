1. Os três principais riscos são a falta de encapsulamento, a duplicação de código e a possibilidade de inconsistências nas regras financeiras, permitindo alterações indevidas nos saldos.

2. Quando a instrução new ContaCorrente(...) é executada, o PHP cria um objeto na memória e inicializa suas propriedades. O método __construct() é executado automaticamente para configurar o objeto com os valores recebidos.

3. A variável $this representa o objeto atual. O comando $this->saldo acessa o atributo saldo do objeto, enquanto $saldo representa uma variável local, que existe apenas no escopo em que foi declarada.

4. Um desenvolvedor não deve criar um método público setSaldo() que permita alterar o saldo livremente, pois isso possibilitaria definir valores inválidos e ignorar as regras de saque e depósito. O saldo deve ser modificado por operações controladas.

5. O modificador private permite o acesso direto ao atributo ou método somente dentro da própria classe. Já o protected permite o acesso dentro da própria classe e também nas classes filhas que herdam dela.

6. O Constructor Property Promotion, introduzido no PHP 8, permite declarar e inicializar propriedades diretamente nos parâmetros do construtor. Isso reduz a repetição de código e melhora a legibilidade.

7. A palavra-chave readonly impede que uma propriedade seja modificada novamente após sua inicialização permitida. Ela ajuda a proteger informações importantes, como os dados de identificação de um titular.

8. A classe ContaBancaria deve ser abstrata porque representa um modelo geral de conta bancária e não precisa ser instanciada diretamente. As classes ContaCorrente e ContaPoupanca são concretas porque possuem regras específicas de funcionamento.

9. O método transferir(float $valor, ContaBancaria $destino) aceita objetos da classe ContaBancaria ou de suas subclasses. Assim, consegue realizar transferências sem precisar identificar exatamente o tipo da conta de destino, respeitando as regras definidas pelas classes.

10. Retornar false ou null quando um saque é rejeitado pode dificultar a identificação da causa do erro. O uso de exceções de domínio personalizadas permite informar claramente o motivo da rejeição, como saldo insuficiente ou valor inválido, facilitando o tratamento dos erros.