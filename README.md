## 🎁 Sistema de Resgate de Brindes de Final de Ano 🎄

Este é um sistema web simples e robusto, desenvolvido em **PHP**, para gerenciar a entrega de brindes aos funcionários da **Aliança Industrial**, garantindo que cada um receba **apenas um brinde** de forma eficiente e rastreável.

---

## ✨ Funcionalidades Principais

  * **Cadastro e Geração de QR Code:** O funcionário insere seu **CPF** ou **Matrícula** para gerar um QR Code único, que pode ser salvo ou impresso.
  * **Controle de Duplicidade:** O funcionário pode gerar o QR Code quantas vezes quiser enquanto o brinde estiver pendente. Após a baixa, a geração é **automaticamente bloqueada**.
  * **Área Segura do RH:** Acessada via autenticação HTTP Basic, permite dar baixa nas entregas.
  * **Leitura Versátil:** O RH pode escanear o QR Code usando a **câmera do celular** ou inserir o código manualmente.
  * **Rastreio em Tempo Real:** A tela do RH exibe uma lista atualizada de todos os funcionários que já tiveram o brinde entregue.
  * **Validação Reforçada:** O cadastro inclui validação do **dígito verificador do CPF** e verifica se a combinação CPF/Matrícula é única.
  * **Sistema de Logs:** Registra todas as ações importantes em arquivo CSV para auditoria.

---

## 🛠️ Tecnologias Utilizadas

| Componente | Tecnologia | Descrição |
| :--- | :--- | :--- |
| **Backend** | PHP 7.4+ | Linguagem principal do servidor |
| **QR Code** | Google Charts API | Geração dinâmica de códigos QR |
| **Frontend** | HTML/CSS/JS 🎨 | Interface com design em **Azul Escuro** e **Amarelo** |

---

## 📂 Estrutura do Projeto

```
/brindes-alianca/
├── config.php              # ⚙️ Configurações centralizadas
├── .htaccess              # 🔒 Segurança e otimizações Apache
├── index.php              # 🏠 Página inicial (funcionários)
├── rh.php                 # 👔 Área do RH (scanner QR)
├── dar_baixa.php          # ✅ Processamento de baixa
├── rh_funcionarios.php    # 📋 Lista de funcionários
├── rh_logs.php            # 📊 Visualização de logs
├── rh_logout.php          # 🚪 Logout do RH
├── brindes.db             # 💾 Banco de dados SQLite
├── data_log.csv           # 📝 Arquivo de logs
├── deploy.sh              # 🚀 Script de deploy automático
├── verify.php             # 🔍 Verificação do sistema (excluir após uso)
├── imgs/                  # 🖼️ Imagens e logo
├── inc/                   # 📦 Funções PHP
│   └── functions.php
├── scripts/               # 🔧 Scripts auxiliares
└── templates/             # 🎨 Templates HTML/PHP
    ├── base.php
    ├── funcionario_home.php
    ├── qr_code_display.php
    ├── rh_home.php
    ├── rh_status.php
    ├── rh_confirmacao.php
    ├── rh_funcionarios.php
    ├── rh_logs.php
    └── status.php
```

---

## 🌐 URLs de Acesso

Após a instalação, o sistema estará disponível em:

| Página | URL | Descrição |
|--------|-----|-----------|
| **Página Inicial** | http://brindes.alianca.ind.br/ | Funcionários geram QR Code |
| **Área do RH** | http://brindes.alianca.ind.br/rh.php | Scanner e controle de entregas |
| **Funcionários** | http://brindes.alianca.ind.br/rh_funcionarios.php | Lista completa de funcionários |
| **Logs** | http://brindes.alianca.ind.br/rh_logs.php | Data Log |