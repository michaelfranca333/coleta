// Variáveis globais
let currentPage = 1;
let userData = {};
let answers = {};

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Configurar máscaras de input
    setupInputMasks();
    
    // Configurar upload de arquivos
    setupFileUploads();
    
    // Mostrar primeira página
    showPage(1);
}

// Navegação entre páginas
function showPage(pageNumber) {
    // Esconder todas as páginas
    const pages = document.querySelectorAll('.page');
    pages.forEach(page => page.classList.remove('active'));
    
    // Mostrar página atual
    const targetPage = document.getElementById(`page${pageNumber}`);
    if (targetPage) {
        targetPage.classList.add('active');
        currentPage = pageNumber;
        
        // Scroll para o topo
        window.scrollTo(0, 0);
        
        // Animação de entrada
        targetPage.style.opacity = '0';
        setTimeout(() => {
            targetPage.style.opacity = '1';
        }, 50);
    }
}

function nextPage() {
    if (currentPage < 5) {
        showPage(currentPage + 1);
    }
}

function previousPage() {
    if (currentPage > 1) {
        showPage(currentPage - 1);
    }
}

// Validação e navegação do formulário de cadastro
function validateAndNext() {
    const form = document.getElementById('cadastroForm');
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;
    
    // Limpar erros anteriores
    inputs.forEach(input => {
        input.classList.remove('error');
        const errorMsg = input.parentNode.querySelector('.error-message');
        if (errorMsg) errorMsg.remove();
    });
    
    // Validar cada campo
    inputs.forEach(input => {
        if (!input.value.trim()) {
            showInputError(input, 'Este campo é obrigatório');
            isValid = false;
        } else {
            // Validações específicas
            if (input.type === 'email' && !isValidEmail(input.value)) {
                showInputError(input, 'Digite um e-mail válido');
                isValid = false;
            }
            
            if (input.type === 'tel' && !isValidPhone(input.value)) {
                showInputError(input, 'Digite um telefone válido');
                isValid = false;
            }
        }
    });
    
    if (isValid) {
        // Salvar dados do usuário
        userData.nome = document.getElementById('nome').value;
        userData.telefone = document.getElementById('telefone').value;
        userData.email = document.getElementById('email').value;
        userData.cidade = document.getElementById('cidade').value;
        
        // Adicionar loading ao botão
        const btn = event.target;
        btn.classList.add('loading');
        btn.disabled = true;
        
        // Simular processamento
        setTimeout(() => {
            btn.classList.remove('loading');
            btn.disabled = false;
            nextPage();
        }, 1000);
    }
}

// Função para mostrar erro em input
function showInputError(input, message) {
    input.classList.add('error');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    
    input.parentNode.appendChild(errorDiv);
    
    // Focar no primeiro campo com erro
    if (input.parentNode.parentNode.querySelector('.error') === input) {
        input.focus();
    }
}

// Validações
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^\(\d{2}\)\s\d{4,5}-\d{4}$/;
    return phoneRegex.test(phone) || phone.replace(/\D/g, '').length >= 10;
}

// Seleção de respostas nas perguntas
function selectAnswer(button, questionId) {
    // Remover seleção anterior da mesma pergunta
    const questionItem = button.closest('.question-item');
    const buttons = questionItem.querySelectorAll('.btn-option');
    buttons.forEach(btn => btn.classList.remove('selected'));
    
    // Selecionar resposta atual
    button.classList.add('selected');
    
    // Salvar resposta
    answers[questionId] = button.dataset.answer;
    
    // Verificar se todas as perguntas foram respondidas
    checkAllQuestionsAnswered();
}

function checkAllQuestionsAnswered() {
    const totalQuestions = document.querySelectorAll('.question-item').length;
    const answeredQuestions = Object.keys(answers).length;
    
    if (answeredQuestions === totalQuestions) {
        // Verificar se as respostas são positivas
        const allPositive = Object.values(answers).every(answer => answer === 'sim');
        
        if (allPositive) {
            showFeedback();
        } else {
            showNegativeFeedback();
        }
    }
}

function showFeedback() {
    const feedbackBox = document.getElementById('feedback');
    const btnAvancar = document.getElementById('btnAvancar');
    
    feedbackBox.style.display = 'block';
    btnAvancar.style.display = 'flex';
    
    // Scroll suave para o feedback
    feedbackBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showNegativeFeedback() {
    const feedbackBox = document.getElementById('feedback');
    feedbackBox.innerHTML = `
        <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i>
        <p>Infelizmente você não atende aos requisitos mínimos para esta vaga. Mas não desista! Temos outras oportunidades que podem ser adequadas para você.</p>
    `;
    feedbackBox.style.display = 'block';
    feedbackBox.style.background = 'rgba(255, 193, 7, 0.1)';
    feedbackBox.style.borderColor = '#ffc107';
    
    // Não mostrar botão de avançar
    document.getElementById('btnAvancar').style.display = 'none';
}

// Finalizar cadastro
function finalizarCadastro() {
    const form = document.getElementById('validacaoForm');
    const fileInputs = form.querySelectorAll('input[type="file"]');
    let isValid = true;
    
    // Verificar se todos os arquivos foram enviados
    fileInputs.forEach(input => {
        if (!input.files || input.files.length === 0) {
            showFileError(input, 'Por favor, envie este documento');
            isValid = false;
        }
    });
    
    if (isValid) {
        // Salvar dados dos documentos
        userData.documentos = {
            documento1: fileInputs[0].files[0].name,
            documento2: fileInputs[1].files[0].name
        };
        
        // Adicionar loading ao botão
        const btn = event.target;
        btn.classList.add('loading');
        btn.disabled = true;
        
        // Simular upload e processamento
        setTimeout(() => {
            btn.classList.remove('loading');
            btn.disabled = false;
            
            // Enviar dados (simulado)
            submitUserData();
            
            nextPage();
        }, 2000);
    }
}

function showFileError(input, message) {
    const uploadBox = input.closest('.upload-box');
    uploadBox.style.borderColor = '#dc3545';
    
    // Remover mensagem de erro anterior
    const existingError = uploadBox.parentNode.querySelector('.error-message');
    if (existingError) existingError.remove();
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    errorDiv.style.color = '#dc3545';
    errorDiv.style.marginTop = '10px';
    
    uploadBox.parentNode.appendChild(errorDiv);
}

// Configurar upload de arquivos
function setupFileUploads() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const uploadBox = input.closest('.upload-box');
            const uploadContent = uploadBox.querySelector('.upload-content');
            
            if (file) {
                // Validar tipo de arquivo
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
                if (!validTypes.includes(file.type)) {
                    showFileError(input, 'Formato não suportado. Use JPG, PNG ou PDF');
                    input.value = '';
                    return;
                }
                
                // Validar tamanho (máximo 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showFileError(input, 'Arquivo muito grande. Máximo 5MB');
                    input.value = '';
                    return;
                }
                
                // Mostrar arquivo selecionado
                uploadContent.innerHTML = `
                    <i class="fas fa-check-circle" style="color: #00c851;"></i>
                    <p style="color: #00c851;">Arquivo selecionado:</p>
                    <small style="color: #666;">${file.name}</small>
                `;
                uploadBox.style.borderColor = '#00c851';
                uploadBox.style.background = 'rgba(0, 200, 81, 0.1)';
                
                // Remover mensagem de erro se existir
                const errorMsg = uploadBox.parentNode.querySelector('.error-message');
                if (errorMsg) errorMsg.remove();
            }
        });
        
        // Drag and drop
        const uploadBox = input.closest('.upload-box');
        
        uploadBox.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadBox.style.borderColor = '#00ff88';
            uploadBox.style.background = 'rgba(255, 255, 255, 0.1)';
        });
        
        uploadBox.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadBox.style.borderColor = 'rgba(255, 255, 255, 0.5)';
            uploadBox.style.background = 'rgba(255, 255, 255, 0.05)';
        });
        
        uploadBox.addEventListener('drop', function(e) {
            e.preventDefault();
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                input.dispatchEvent(new Event('change'));
            }
            uploadBox.style.borderColor = 'rgba(255, 255, 255, 0.5)';
            uploadBox.style.background = 'rgba(255, 255, 255, 0.05)';
        });
    });
}

// Configurar máscaras de input
function setupInputMasks() {
    // Máscara de telefone
    const phoneInput = document.getElementById('telefone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                }
            }
            
            e.target.value = value;
        });
    }
}

// Enviar dados do usuário para o servidor PHP
function submitUserData() {
    console.log('Enviando dados do usuário:', userData);
    console.log('Respostas:', answers);
    
    // Criar FormData para enviar arquivos e dados
    const formData = new FormData();
    
    // Adicionar dados do usuário
    formData.append('nome', userData.nome || '');
    formData.append('telefone', userData.telefone || '');
    formData.append('email', userData.email || '');
    formData.append('cidade', userData.cidade || '');
    
    // Adicionar respostas das perguntas
    formData.append('resposta_internet', answers.q1 || '');
    formData.append('resposta_disponibilidade', answers.q2 || '');
    
    // Adicionar arquivos se existirem
    const documento1 = document.getElementById('documento1');
    const documento2 = document.getElementById('documento2');
    
    if (documento1 && documento1.files[0]) {
        formData.append('documento1', documento1.files[0]);
    }
    
    if (documento2 && documento2.files[0]) {
        formData.append('documento2', documento2.files[0]);
    }
    
    // Enviar para o servidor PHP
    fetch('upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Resposta do servidor:', data);
        
        if (data.success) {
            // Salvar ID do lead para referência
            userData.leadId = data.lead_id;
            
            // Log de sucesso
            console.log('Lead cadastrado com sucesso! ID:', data.lead_id);
            
            // Tracking de conversão
            trackEvent('lead_submitted', {
                lead_id: data.lead_id,
                arquivos_enviados: data.arquivos_salvos || 0
            });
        } else {
            console.error('Erro do servidor:', data.message);
            
            // Mostrar erro para o usuário (opcional)
            // alert('Erro ao processar cadastro: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro na requisição:', error);
        
        // Em caso de erro, ainda permite continuar o fluxo
        // para não interromper a experiência do usuário
        trackEvent('lead_submission_error', {
            error: error.message
        });
    });
}

// Voltar ao início
function voltarInicio() {
    // Limpar dados
    userData = {};
    answers = {};
    
    // Resetar formulários
    const forms = document.querySelectorAll('form');
    forms.forEach(form => form.reset());
    
    // Resetar seleções
    const selectedButtons = document.querySelectorAll('.btn-option.selected');
    selectedButtons.forEach(btn => btn.classList.remove('selected'));
    
    // Esconder elementos
    document.getElementById('feedback').style.display = 'none';
    document.getElementById('btnAvancar').style.display = 'none';
    
    // Voltar para primeira página
    showPage(1);
}

// Utilitários
function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value);
}

function formatDate(date) {
    return new Intl.DateTimeFormat('pt-BR').format(date);
}

// Tracking de eventos (opcional)
function trackEvent(eventName, eventData = {}) {
    console.log(`Evento: ${eventName}`, eventData);
    
    // Aqui você pode implementar tracking com Google Analytics, Facebook Pixel, etc.
    /*
    if (typeof gtag !== 'undefined') {
        gtag('event', eventName, eventData);
    }
    
    if (typeof fbq !== 'undefined') {
        fbq('track', eventName, eventData);
    }
    */
}

// Event listeners para tracking
document.addEventListener('DOMContentLoaded', function() {
    trackEvent('page_view', { page: 'landing' });
});

// Adicionar listeners para botões principais
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-primary')) {
        const buttonText = e.target.textContent.trim();
        trackEvent('button_click', { 
            button: buttonText,
            page: currentPage 
        });
    }
});

// Prevenção de spam/bot
let interactionCount = 0;
let startTime = Date.now();

function checkHumanBehavior() {
    interactionCount++;
    const timeSpent = Date.now() - startTime;
    
    // Verificações básicas anti-bot
    if (timeSpent < 5000 && interactionCount > 10) {
        console.warn('Comportamento suspeito detectado');
        return false;
    }
    
    return true;
}

// Adicionar verificação em eventos importantes
document.addEventListener('click', checkHumanBehavior);
document.addEventListener('input', checkHumanBehavior);

// Salvar progresso no localStorage (opcional)
function saveProgress() {
    const progress = {
        currentPage: currentPage,
        userData: userData,
        answers: answers,
        timestamp: Date.now()
    };
    
    localStorage.setItem('funil_progress', JSON.stringify(progress));
}

function loadProgress() {
    const saved = localStorage.getItem('funil_progress');
    if (saved) {
        const progress = JSON.parse(saved);
        
        // Verificar se não é muito antigo (24 horas)
        if (Date.now() - progress.timestamp < 24 * 60 * 60 * 1000) {
            userData = progress.userData || {};
            answers = progress.answers || {};
            
            // Restaurar campos do formulário se existirem dados
            if (userData.nome) {
                const nomeInput = document.getElementById('nome');
                if (nomeInput) nomeInput.value = userData.nome;
            }
            // ... outros campos
        }
    }
}

// Salvar progresso automaticamente
setInterval(saveProgress, 30000); // A cada 30 segundos

// Carregar progresso ao inicializar
document.addEventListener('DOMContentLoaded', loadProgress);