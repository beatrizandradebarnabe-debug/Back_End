# Parte A — Exercícios teóricos

**1. Protocolo Stateless**
 - O HTTP é um protocolo stateless, ou seja, não guarda automaticamente o estado das requisições anteriores.<br> Cada requisição é tratada de forma independente.

 - Cookies e sessões permitem que a aplicação reconheça o usuário entre diferentes requisições, <br> mantendo informações como o login realizado e o perfil de acesso.

 **2. Cookies vs. sessões**
- *Cookies*: são armazenados no navegador do usuário e enviados ao servidor nas requisições correspondentes.

- **$_SESSION**: armazena os dados da sessão no servidor. O navegador normalmente mantém apenas o identificador da sessão em um cookie.<br>
As sessões são geralmente mais adequadas para informações confidenciais, pois os dados ficam no servidor. <br> Mesmo assim, é necessário proteger o identificador da sessão e configurar corretamente os cookies.

**3. A flag HttpOnly**
- A configuração **HttpOnly => true** impede que JavaScript no navegador leia diretamente o cookie por meio de mecanismos como document.cookie.<br>
Isso reduz o risco de um ataque XSS roubar o identificador da sessão. <br> 
Entretanto, **não elimina o XSS nem impede todos os ataques de sequestro de sessão: um script malicioso ainda pode executar ações na página comprometida**. Por isso, também são necessárias medidas contra XSS, como escapar corretamente os dados exibidos.

**4. A flag SameSite**
- O atributo SameSite=Lax restringe o envio de cookies em várias requisições iniciadas por outros sites, mas permite determinados acessos de navegação, <br> como links de nível superior usando métodos seguros.<

- Sua principal finalidade é ajudar a reduzir ataques de **CSRF (Cross-Site Request Forgery)**, <br> nos quais alguém tenta induzir um usuário autenticado a executar uma ação sem sua intenção.

**5. Ataque de Session Fixation**
- O Session Fixation ocorre quando um invasor consegue fazer a vítima utilizar um identificador de sessão conhecido por ele.<br>
Após o login bem-sucedido, deve-se executar:

```php
session_regenerate_id(true);
```

Isso cria um novo identificador de sessão e solicita a remoção dos dados da sessão antiga. <br> Dessa forma, o identificador anterior não deve continuar servindo como credencial de acesso após a autenticação.

**6. MD5 e Rainbow Tables**
- MD5 e SHA-256 são algoritmos rápidos demais para armazenar senhas diretamente. Essa velocidade <br> permite que invasores testem grandes quantidades de combinações por segundo.
As Rainbow Tables são tabelas pré-computadas que ajudam a relacionar hashes a possíveis senhas. O uso de <br>  um algoritmo específico para senhas, como Argon2id, com salt individual e custo computacional elevado, dificulta esse tipo de ataque.

**7. O papel do Salt**
- O salt é um valor aleatório adicionado ao processo de geração do hash da senha.

- Com salts diferentes, dois usuários que utilizam a mesma senha normalmente terão hashes diferentes. Isso <br>  dificulta o reaproveitamento de hashes pré-computados e a identificação de senhas iguais pelo banco de <br> dados.

- No PHP, password_hash() gera e incorpora automaticamente o salt necessário ao formato do hash.

**8. Argon2id vs. Bcrypt**
- O Argon2id permite configurar o consumo de memória, além do custo de processamento. Isso dificulta <br>ataques em grande escala com GPUs e circuitos especializados, pois esses equipamentos precisam dedicar <br> recursos para cada tentativa.
- O Bcrypt também é uma opção segura quando configurado corretamente. O Argon2id oferece a vantagem <br>de permitir uma resistência baseada em memória, mas a segurança depende da configuração e dos recursos <br>disponíveis no servidor.

**9. Timing Attacks**
- O método recomendado é:

```php
password_verify($senhaDigitada, $hashSalvo);
```

A função verifica a senha utilizando o algoritmo e os parâmetros registrados no hash. Ela também é projetada<br> para realizar a comparação de maneira resistente a ataques de temporização.
O operador **===** compara strings <br>literalmente e não verifica uma senha contra um hash de senha de forma apropriada.