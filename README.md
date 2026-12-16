# Wave of Study

Sistema web de organização de estudos desenvolvido para auxiliar estudantes no planejamento visual e prático de aulas semanais, provas e entregas de trabalhos em um cronograma mensal interativo.

---

## Sobre o Projeto

O **Wave of Study** tem como objetivo centralizar e facilitar a rotina acadêmica de estudantes. Por meio de uma interface moderna e intuitiva, o usuário pode criar múltiplos cronogramas mensais de estudo, organizar suas disciplinas recorrentes e datas de avaliações, acompanhar seu progresso diário e exportar seu planejamento em PDF pronto para impressão.

### Principais Funcionalidades Implementadas:
- **Autenticação Completa:** Cadastro de novos usuários, login, recuperação de senha e gerenciamento de sessão.
- **Gestão de Perfil:** Atualização de nome, e-mail, alteração de senha, envio ou remoção de foto de perfil (avatar) e exclusão segura da conta.
- **Múltiplos Calendários Mensais:** Criação e exclusão de cronogramas personalizados por mês e ano de referência.
- **Atividades Semanais e Pontuais:**
  - *Aulas Semanais:* Cadastro de disciplinas com repetição automática nos dias da semana selecionados ao longo de todo o mês.
  - *Provas e Entregas:* Agendamento de eventos com data específica destacados visualmente no calendário.
- **Controle de Progresso:** Marcação de atividades concluídas diretamente nas células do calendário com um clique.
- **Exportação e Impressão (PDF):** Layout otimizado para impressão em folha A4 paisagem (página única), preservando as cores e a estrutura visual do cronograma.

---

## Integrantes

- **Maryanna Ramos de Oliveira - 34°**
- **Mary Cecilia Ramos de Oliveira - 35°**

---

## Tecnologias Utilizadas

- **Back-end:** PHP 8.2+, Laravel 11 / 12 (Laravel Breeze)
- **Front-end:** Blade Templates, Tailwind CSS, Alpine.js, HTML5, CSS3
- **Banco de Dados:** SQLite (padrão de desenvolvimento) / MySQL
- **Gerenciadores de Pacotes e Build:** Composer, NPM, Vite

---

## Pré-requisitos (O que instalar antes de começar)

Para que o projeto funcione no seu computador, instale as ferramentas abaixo antes de baixar o código:

1. **Git:** Para clonar o repositório do GitHub ([https://git-scm.com/downloads](https://git-scm.com/downloads)).
2. **PHP (versão 8.2 ou superior):** Linguagem principal do back-end onde o Laravel roda ([https://www.php.net/downloads](https://www.php.net/downloads) ou via Laragon/XAMPP). Certifique-se de que as extensões `pdo_sqlite`, `mbstring`, `fileinfo`, `openssl`, `xml`, `curl` e `zip` estejam habilitadas no arquivo `php.ini`.
3. **Composer:** Gerenciador de dependências do PHP ([https://getcomposer.org/download/](https://getcomposer.org/download/)).
4. **Node.js (versão 18 ou superior) e NPM:** Necessários para instalar as dependências visuais e compilar o CSS e o JavaScript com o Vite ([https://nodejs.org/](https://nodejs.org/)).
5. **Visual Studio Code (Opcional):** Editor de código para visualizar os arquivos e usar o terminal integrado ([https://code.visualstudio.com/](https://code.visualstudio.com/)).

Para verificar se tudo já está instalado, execute no terminal:
```bash
git --version
php -v
composer -V
node -v
npm -v
```

---

## Como Baixar, Configurar e Abrir o Projeto (Passo a Passo)

Siga atentamente todas as etapas abaixo na ordem em que aparecem:

### Etapa 1: Baixar o projeto do GitHub
1. Abra o terminal do seu sistema operacional (no Windows, pode ser o PowerShell ou Prompt de Comando; no Linux ou macOS, abra o Terminal).
2. Navegue até a pasta onde você costuma salvar seus projetos (exemplo: `cd Desktop` ou `cd Documentos`).
3. Execute o comando abaixo para baixar o repositório:
```bash
git clone https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git
```
4. Entre na pasta do projeto que acabou de ser baixada:
```bash
cd SEU-REPOSITORIO
```

### Etapa 2: Abrir o projeto no Visual Studio Code (Opcional)
Se você quiser abrir o projeto no VS Code para ver os arquivos e rodar os próximos comandos pelo terminal integrado dele:
1. Ainda dentro da pasta do projeto no terminal, digite:
```bash
code .
```
2. Com o VS Code aberto, pressione `Ctrl + '` (ou clique no menu superior em **Terminal > Novo Terminal**) para abrir o terminal na parte inferior da tela.

### Etapa 3: Instalar as dependências do Back-end (Laravel)
Quando baixamos um projeto do GitHub, a pasta `vendor` não vem junto por ser muito pesada. Para baixar todas as bibliotecas do PHP/Laravel, execute:
```bash
composer install
```
Aguarde o término do download até o cursor voltar a piscar no terminal.

### Etapa 4: Instalar as dependências do Front-end (Tailwind / Vite)
Assim como no PHP, a pasta `node_modules` também precisa ser instalada. Execute:
```bash
npm install
```
Aguarde finalizar a instalação dos pacotes.

### Etapa 5: Criar e configurar o arquivo `.env`
O arquivo `.env` guarda as configurações locais do seu projeto (como nome da aplicação, chave de segurança e conexão com o banco de dados). Ele não vai para o GitHub por segurança, então você deve criá-lo a partir do arquivo de exemplo `.env.example`:

- **Se você usa Linux ou macOS:**
```bash
cp .env.example .env
```

- **Se você usa Windows (CMD ou PowerShell):**
```bash
copy .env.example .env
```

Em seguida, gere a chave de criptografia obrigatória do Laravel:
```bash
php artisan key:generate
```
*(Você verá uma mensagem verde informando que a chave da aplicação foi definida com sucesso).*

### Etapa 6: Criar o Banco de Dados e configurar o envio de fotos
O projeto utiliza o SQLite como banco de dados padrão, o que facilita a execução sem precisar instalar servidores pesados como MySQL.

1. Crie o arquivo vazio do banco de dados dentro da pasta `database`:
   - **No Linux ou macOS:**
   ```bash
   touch database/database.sqlite
   ```
   - **No Windows (PowerShell):**
   ```bash
   New-Item -ItemType File -Path database/database.sqlite -Force
   ```
   *(Caso prefira, você também pode criar manualmente um arquivo vazio chamado `database.sqlite` dentro da pasta `database` usando o explorador de arquivos ou o VS Code).*

2. Crie todas as tabelas do sistema no banco de dados (usuários, calendários, matérias e sessões):
```bash
php artisan migrate
```
*(Se o terminal perguntar se deseja criar o banco de dados SQLite, digite `yes` e aperte Enter).*

3. Crie o atalho público para que as fotos de perfil enviadas pelos usuários apareçam na tela:
```bash
php artisan storage:link
```

### Etapa 7: Compilar o visual do site (CSS e JavaScript)
Antes de ligar o servidor, compile os arquivos de estilo do projeto para que o layout funcione corretamente:
```bash
npm run build
```

### Etapa 8: Iniciar o servidor e abrir o projeto no navegador
Agora que tudo está instalado e configurado, inicie o servidor local do Laravel com o comando:
```bash
php artisan serve
```

O terminal exibirá uma mensagem parecida com:
```text
INFO  Server running on [http://127.0.0.1:8000].
```

**Para abrir e usar o sistema:**
1. Mantenha esse terminal aberto (se você fechar o terminal, o site sai do ar).
2. Abra o seu navegador de internet (Google Chrome, Microsoft Edge, Firefox ou Brave).
3. Na barra de endereços lá em cima, digite exatamente:
```text
http://127.0.0.1:8000
```
4. Pressione **Enter**. A tela inicial do **Wave of Study** será exibida. Clique em **Criar Conta** para fazer seu primeiro cadastro e começar a montar seus calendários de estudo.

### Como fechar o projeto quando terminar de usar:
1. Feche a aba do navegador.
2. Volte ao terminal onde o servidor está rodando e pressione `Ctrl + C` no teclado para encerrar a execução.
