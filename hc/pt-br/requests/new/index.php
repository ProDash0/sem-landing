<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat de Agendamento – Supermix</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --chat-bg: #f4f7f6;
            --agent-bubble: #ffffff;
            --user-bubble: #ED3024;
            --agent-text: #333333;
            --user-text: #ffffff;
        }

        body {
            background-color: var(--chat-bg);
        }

        .chat-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .chat-bubble {
            max-width: 85%;
            padding: 15px 20px;
            border-radius: 20px;
            font-size: 15px;
            position: relative;
            line-height: 1.5;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            animation: bubbleAppear 0.4s ease-out;
        }

        @keyframes bubbleAppear {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .chat-bubble.agent {
            background-color: var(--agent-bubble);
            color: var(--agent-text);
            align-self: flex-start;
            border-bottom-left-radius: 2px;
        }

        .chat-bubble.user {
            background: linear-gradient(135deg, #ED3024 0%, #cc291f 100%);
            color: var(--user-text);
            align-self: flex-end;
            border-bottom-right-radius: 2px;
            box-shadow: 0 4px 15px rgba(237, 48, 36, 0.2);
        }

        .agent-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 600;
            color: #666;
        }

        .agent-info i {
            font-size: 24px;
            color: var(--user-bubble);
        }

        .typing {
            display: none;
            align-items: center;
            gap: 5px;
            padding: 10px 15px;
            background: var(--agent-bubble);
            border-radius: 15px;
            width: fit-content;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .typing-dots {
            display: flex;
            gap: 4px;
        }

        .typing-dots span {
            width: 6px;
            height: 6px;
            background: #aaa;
            border-radius: 50%;
            animation: typingEffect 1.4s infinite;
        }

        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typingEffect {
            0%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-5px); }
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .chat-input-area {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
            margin-top: auto;
        }

        .chat-input-area .form-field {
            margin-bottom: 0;
        }

        .next-btn {
            background: var(--user-bubble);
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
            transition: all 0.2s;
        }

        .next-btn:hover {
            background: #cc291f;
        }

        /* Hide default header/footer parts to focus on chat */
        header { background: #000; padding: 15px; }
        header img { height: 35px; }
        
        .chat-history {
            flex: 1;
            overflow-y: auto;
            max-height: 70vh;
            padding-bottom: 20px;
            scrollbar-width: thin;
        }

        .radio-options {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .radio-option {
            flex: 1;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .radio-option:hover {
            border-color: var(--user-bubble);
            background: #fff5f5;
        }

        .radio-option input {
            display: none;
        }

        .radio-option.selected {
            border-color: var(--user-bubble);
            background: #fff5f5;
            color: var(--user-bubble);
            font-weight: 600;
            box-shadow: inset 0 0 0 1px var(--user-bubble);
        }

        /* Mobile Optimization */
        @media (max-width: 480px) {
            .chat-container {
                padding: 10px;
                margin: 0;
                height: 100vh;
                max-width: 100%;
            }
            .chat-history {
                max-height: none;
            }
            .chat-bubble {
                font-size: 14px;
                padding: 12px 15px;
            }
            .chat-input-area {
                border-radius: 15px 15px 0 0;
                padding: 15px;
            }
        }
    </style>
    <script src="https://unpkg.com/imask"></script>
</head>

<body>

    <header>
        <div style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            <a href="../../../../index.php">
                <img src="https://ajuda.supermix.com.br/hc/theming_assets/01J0KME0ZD1AE4EDRVZB4ATS3E" alt="Supermix Logo">
            </a>
        </div>
    </header>

    <main class="chat-container">
        <div class="chat-history" id="chatHistory">
            <!-- Messages will appear here -->
        </div>

        <div id="typingIndicator" class="typing">
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <span style="font-size: 13px; color: #888; margin-left: 5px;">Riquelme Sales está escrevendo...</span>
        </div>

        <div class="chat-input-area" id="inputArea">
            <form id="conversationalForm" action="../../../../submit_ticket.php" method="POST">
                
                <!-- Step 1: Ticket Type -->
                <div class="form-step active" data-step="1">
                    <label for="ticket_form" style="display: block; margin-bottom: 10px; font-weight: 600;">Como posso te ajudar hoje?</label>
                    <select id="ticket_form" name="ticket_form_id" class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                        <option value="Solicitação de Orçamento" selected>Solicitação de Orçamento</option>
                        <option value="Reclamação ou Outros">Reclamação, Prorrogação ou Outros</option>
                    </select>
                    <button type="button" class="next-btn" onclick="nextStep(1)">Continuar</button>
                </div>

                <!-- Step 2: Name -->
                <div class="form-step" data-step="2">
                    <label for="nome" style="display: block; margin-bottom: 10px; font-weight: 600;">Pode me informar seu nome completo ou da empresa?</label>
                    <input type="text" id="nome" name="request[custom_fields][27667862404749]" placeholder="Digite aqui..." class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" class="next-btn" onclick="nextStep(2)">Continuar</button>
                </div>

                <!-- Step 3: Phone -->
                <div class="form-step" data-step="3">
                    <label for="phone" style="display: block; margin-bottom: 10px; font-weight: 600;">Qual seu melhor telefone para contato?</label>
                    <input type="text" id="phone" name="request[custom_fields][32559031982989]" placeholder="(00) 00000-0000" class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" class="next-btn" onclick="nextStep(3)">Continuar</button>
                </div>

                <!-- Step 4: Email -->
                <div class="form-step" data-step="4">
                    <label for="email" style="display: block; margin-bottom: 10px; font-weight: 600;">E qual seu e-mail?</label>
                    <input type="email" id="email" name="request[anonymous_requester_email]" placeholder="seu@email.com" class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" class="next-btn" onclick="nextStep(4)">Continuar</button>
                </div>

                <!-- Step 5: Address -->
                <div class="form-step" data-step="5">
                    <label for="endereco" style="display: block; margin-bottom: 10px; font-weight: 600;">Qual o endereço da obra (ou CEP)?</label>
                    <input type="text" id="endereco" name="request[custom_fields][23858051302413]" placeholder="Rua, Número, Bairro, Cidade..." class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" class="next-btn" onclick="nextStep(5)">Continuar</button>
                </div>

                <!-- Step 6: Volume -->
                <div class="form-step" data-step="6">
                    <label for="volume" style="display: block; margin-bottom: 10px; font-weight: 600;">Volume de concreto (m³) – laje/piso/radier:</label>
                    <input type="text" id="volume" name="request[custom_fields][volume_concreto]" placeholder="Ex: 8 metros cúbicos" class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" class="next-btn" onclick="nextStep(6)">Continuar</button>
                </div>

                <!-- Step 7: Schedule -->
                <div class="form-step" data-step="7">
                    <label for="data_hora" style="display: block; margin-bottom: 10px; font-weight: 600;">Qual a data e horário pretendido?</label>
                    <input type="text" id="data_hora" name="request[custom_fields][data_horario]" placeholder="Ex: Dia 20 às 14h" class="form-control" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" class="next-btn" onclick="nextStep(7)">Continuar</button>
                </div>

                <!-- Step 8: Pump -->
                <div class="form-step" data-step="8">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600;">Irá necessitar de bomba de concreto?</label>
                    <div class="radio-options">
                        <div class="radio-option" onclick="selectRadio(this, 'Sim')">Sim</div>
                        <div class="radio-option" onclick="selectRadio(this, 'Não')">Não</div>
                    </div>
                    <input type="hidden" name="request[custom_fields][necessita_bomba]" id="pumpInput">
                    <button type="button" class="next-btn" onclick="nextStep(8)">Verificar Termos</button>
                </div>

                <!-- Step 9: LGPD & Submit -->
                <div class="form-step" data-step="9">
                    <div style="background: #fdf2f2; padding: 15px; border-radius: 8px; margin-bottom: 15px; font-size: 13px;">
                        <input type="checkbox" id="lgpd" name="request[custom_fields][37166860801805]" required>
                        <label for="lgpd" style="display: inline; margin-left: 5px;">Estou de acordo em fornecer meus dados para atendimento conforme a LGPD.</label>
                    </div>
                    <button type="submit" class="next-btn" style="background: #28a745;">Finalizar Agendamento <i class="fas fa-check-circle"></i></button>
                </div>

            </form>
        </div>
    </main>

    <script>
        const chatHistory = document.getElementById('chatHistory');
        const typingIndicator = document.getElementById('typingIndicator');
        const inputArea = document.getElementById('inputArea');

        const script = {
            1: "Olá! Seja bem-vindo à Supermix Concretos. Meu nome é Riquelme Sales.",
            2: "Perfeito. Para começarmos, como devo te chamar?",
            3: "Muito prazer! Qual seu telefone de contato?",
            4: "E o seu e-mail institucional ou pessoal?",
            5: "Entendido. Qual o endereço completo da obra?",
            6: "Agora sobre o concreto, qual o volume estimado em m³?",
            7: "Qual a data e o horário que você pretende realizar a concretagem?",
            8: "Você vai precisar de bomba de concreto para esta obra?",
            9: "Excelente! Dados coletados. Por favor, aceite os termos para finalizar."
        };

        function addMessage(text, type = 'agent') {
            const bubble = document.createElement('div');
            bubble.className = `chat-bubble ${type}`;
            
            if (type === 'agent') {
                const info = document.createElement('div');
                info.className = 'agent-info';
                info.innerHTML = '<i class="fas fa-headset"></i> Riquelme Sales';
                chatHistory.appendChild(info);
            }
            
            bubble.innerText = text;
            chatHistory.appendChild(bubble);
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }

        async function showAgentMessage(step) {
            typingIndicator.style.display = 'flex';
            chatHistory.scrollTop = chatHistory.scrollHeight;
            
            await new Promise(r => setTimeout(r, 1500)); // Simulate typing
            
            typingIndicator.style.display = 'none';
            addMessage(script[step]);
        }

        function nextStep(current) {
            let val = "";
            
            if (current === 8) {
                val = document.getElementById('pumpInput').value;
            } else {
                const input = document.querySelector(`.form-step[data-step="${current}"] .form-control`);
                val = input ? input.value : "";
            }
            
            if (val === "") {
                alert("Por favor, preencha este campo.");
                return;
            }

            // Add user's answer to chat
            if (current === 1) {
                addMessage(document.getElementById('ticket_form').value, 'user');
            } else {
                addMessage(val, 'user');
            }

            // Move to next step
            document.querySelector(`.form-step[data-step="${current}"]`).classList.remove('active');
            const next = current + 1;
            
            if (next <= 9) {
                showAgentMessage(next).then(() => {
                    document.querySelector(`.form-step[data-step="${next}"]`).classList.add('active');
                    // Focus next input
                    const nextInput = document.querySelector(`.form-step[data-step="${next}"] .form-control`);
                    if (nextInput) nextInput.focus();
                });
            }
        }

        function selectRadio(el, val) {
            document.querySelectorAll('.radio-option').forEach(opt => opt.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('pumpInput').value = val;
        }

        // Initialize Chat & Phone Mask
        window.onload = () => {
            IMask(document.getElementById('phone'), { mask: '(00) 00000-0000' });
            
            showAgentMessage(1);

            // AJAX Submission with SweetAlert
            const form = document.getElementById('conversationalForm');
            form.onsubmit = async (e) => {
                e.preventDefault();
                
                const formData = new FormData(form);
                
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData
                    });

                    // Even if we don't check JSON (since submit_ticket.php might redirect), 
                    // we show the "Ultra Foda" alert
                    
                    let timerInterval;
                    Swal.fire({
                        title: 'Solicitação Enviada! 🚀',
                        html: 'Sua solicitação foi encaminhada com sucesso para o Riquelme Sales.<br>Você será redirecionado para a página principal em <b></b> segundos.',
                        timer: 5000,
                        timerProgressBar: true,
                        icon: 'success',
                        iconColor: '#ED3024',
                        confirmButtonColor: '#ED3024',
                        background: '#fff',
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        },
                        didOpen: () => {
                            Swal.showLoading();
                            const b = Swal.getHtmlContainer().querySelector('b');
                            timerInterval = setInterval(() => {
                                b.textContent = Math.ceil(Swal.getTimerLeft() / 1000);
                            }, 100);
                        },
                        willClose: () => {
                            clearInterval(timerInterval);
                        }
                    }).then((result) => {
                        window.location.href = '../../../../index.php';
                    });

                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ops...',
                        text: 'Algo deu errado ao enviar. Tente novamente.',
                        confirmButtonColor: '#ED3024'
                    });
                }
            };
        };
    </script>
</body>

</html>