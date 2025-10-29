# 🚀 Funil de Inscrição - Vaga de Emprego Online

Sistema completo de captação de leads para vagas de emprego online, otimizado para Hostinger.

## 📁 Estrutura de Arquivos

### Arquivos Principais
- `index.html` - Funil de 5 páginas responsivo
- `styles.css` - Estilos mobile-first
- `script.js` - JavaScript com validações e upload
- `upload.php` - Processamento de dados e arquivos
- `admin.php` - Painel administrativo

### Arquivos de Segurança
- `.htaccess` - Proteções gerais
- `uploads/.htaccess` - Proteção da pasta de uploads
- `leads/.htaccess` - Proteção dos dados de leads
- `logs/.htaccess` - Proteção dos logs
- `uploads/index.php` - Bloqueio de acesso direto
- `leads/index.php` - Bloqueio de acesso direto
- `logs/index.php` - Bloqueio de acesso direto

## 🎯 Funcionalidades

### Funil de Conversão (5 Páginas)
1. **Landing Page** - Impacto e chamada para ação
2. **Cadastro Rápido** - Dados pessoais essenciais
3. **Qualificação** - Perguntas de compatibilidade
4. **Validação** - Upload de documentos
5. **Confirmação** - Sucesso e próximos passos

### Sistema de Upload
- ✅ Upload de RG/CNH e comprovante de residência
- ✅ Validação de tipos de arquivo (JPG, PNG, PDF)
- ✅ Limite de tamanho (5MB por arquivo)
- ✅ Organização automática por lead
- ✅ Nomes únicos para evitar conflitos

### Painel Administrativo
- ✅ Visualização de todos os leads
- ✅ Download direto dos documentos
- ✅ Estatísticas básicas
- ✅ Exclusão de leads
- ✅ Auto-refresh a cada 30 segundos
- ✅ Acesso protegido por senha

## 🚀 Instalação na Hostinger

### Passo 1: Upload dos Arquivos
1. Acesse o **Gerenciador de Arquivos** da Hostinger
2. Vá para a pasta `public_html`
3. Faça upload de TODOS os arquivos para esta pasta

### Passo 2: Configurar Permissões
Execute no **Terminal** da Hostinger:
```bash
chmod 755 uploads/
chmod 755 leads/
chmod 755 logs/
chmod 644 *.php
chmod 644 *.html
chmod 644 *.css
chmod 644 *.js
```

### Passo 3: Alterar Senha do Admin
Edite o arquivo `admin.php` na linha 7:
```php
$admin_password = 'SuaSenhaSegura123!'; // MUDE ESTA SENHA!
```

### Passo 4: Testar o Sistema
1. Acesse seu site: `https://seudominio.com`
2. Teste o funil completo
3. Acesse o admin: `https://seudominio.com/admin.php`

## 📊 Como Funciona

### Fluxo de Dados
1. **Lead preenche formulário** → Dados salvos no JavaScript
2. **Lead envia documentos** → Arquivos + dados enviados via AJAX
3. **PHP processa tudo** → Salva arquivos e dados
4. **Admin acessa painel** → Visualiza leads e baixa arquivos

### Estrutura de Pastas Criadas
```
public_html/
├── uploads/           # Arquivos dos leads
│   ├── lead_20241202123456_1234/
│   │   ├── lead_20241202123456_1234_doc1_1701234567.jpg
│   │   └── lead_20241202123456_1234_doc2_1701234568.pdf
├── leads/            # Dados dos leads
│   ├── lead_20241202123456_1234.json
│   └── leads.csv
└── logs/             # Logs de atividade
    └── activity.log
```

## 🎨 Design Mobile-First

- **Layout Vertical**: Otimizado para dispositivos móveis
- **Botões Grandes**: Fácil interação no mobile
- **Textos Curtos**: Linguagem simples e direta
- **Cores Impactantes**: Verde para conversão, gradientes modernos
- **Animações Suaves**: Transições profissionais
- **Totalmente Responsivo**: Funciona em todos os dispositivos

## 🔐 Segurança

### Validações de Upload
- ✅ Apenas JPG, PNG e PDF permitidos
- ✅ Tamanho máximo: 5MB por arquivo
- ✅ Nomes de arquivo únicos
- ✅ Validação de tipo MIME
- ✅ Pasta individual para cada lead

### Proteções de Acesso
- ✅ Arquivos PHP maliciosos bloqueados na pasta uploads
- ✅ Acesso direto às pastas bloqueado
- ✅ Listagem de diretórios desabilitada
- ✅ Headers de segurança configurados

### Validações de Dados
- ✅ Sanitização de todos os inputs
- ✅ Validação de email e telefone
- ✅ Proteção contra XSS
- ✅ Logs de tentativas suspeitas

## 📱 Integração com Marketing

### Tracking de Conversões
O sistema está preparado para integrar com:
- Google Analytics (descomente no `script.js`)
- Facebook Pixel (descomente no `script.js`)
- Google Tag Manager

### Exportação de Dados
- **CSV**: `leads/leads.csv` (importar no Excel/Google Sheets)
- **JSON**: Arquivos individuais para integração com APIs
- **Logs**: Análise de comportamento dos usuários

## 🛠️ Personalização

### Cores Principais
- **Verde**: `#00c851` (botões e elementos de sucesso)
- **Gradiente**: `#667eea` para `#764ba2` (fundo)
- **Amarelo**: `#ffc107` (alertas e urgência)

### Fontes
- **Principal**: Inter (Google Fonts)
- **Ícones**: Font Awesome 6.0

### Responsividade
- **Mobile**: até 767px
- **Tablet**: 768px - 1023px  
- **Desktop**: 1024px+

## 📊 Métricas Importantes

### Taxa de Conversão Esperada
- **Página 1 → 2**: 15-25%
- **Página 2 → 3**: 70-80%
- **Página 3 → 4**: 60-70%
- **Página 4 → 5**: 40-60%

### Otimizações Recomendadas
- Teste A/B nos textos principais
- Monitore tempo de permanência
- Analise pontos de abandono
- Otimize para velocidade de carregamento

## 🚨 Troubleshooting

### Erro "Permissão Negada"
```bash
chmod 755 uploads/ leads/ logs/
```

### Arquivos não são salvos
1. Verifique se o PHP tem permissão de escrita
2. Confirme que as pastas foram criadas
3. Verifique os logs de erro do servidor

### Painel admin não carrega
1. Verifique se o PHP está funcionando
2. Confirme que não há erros de sintaxe
3. Verifique os logs de erro

### Upload falha
1. Confirme limite de upload do servidor (php.ini)
2. Verifique tamanho máximo de POST
3. Confirme tipos de arquivo permitidos

## 📞 Suporte

### Logs para Análise
- `logs/activity.log` - Atividades do sistema
- Logs de erro do servidor (painel Hostinger)
- Console do navegador (F12)

### Configurações Recomendadas PHP
```ini
upload_max_filesize = 10M
post_max_size = 20M
max_execution_time = 300
memory_limit = 256M
```

## ✅ Checklist de Instalação

- [ ] Upload de todos os arquivos
- [ ] Configuração de permissões  
- [ ] Alteração da senha do admin
- [ ] Teste completo do funil
- [ ] Teste do painel administrativo
- [ ] Verificação dos logs
- [ ] Backup dos arquivos importantes

---

**🎉 Sistema pronto para capturar leads e salvar documentos automaticamente!**

**Desenvolvido com foco em conversão e experiência do usuário mobile-first.**