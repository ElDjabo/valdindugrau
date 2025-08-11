// Lógica Comum para Jogos (buscar saldo de moedas especiais)
// Esta lógica agora será mais local a cada jogo/calculadora
// e terá sua própria função de notificação.

// Lógica para a Página de Raspadinha
const Scratchpad = {
    canvas: document.getElementById('scratchCanvas'),
    ctx: null,
    isScratching: false,
    revealThreshold: 0.5, 
    cost: 1, 
    moedaBalanceDisplay: document.getElementById('moeda-especial-balance'),
    messageArea: document.getElementById('raspadinha-message'),
    topNotification: document.getElementById('top-notification'), // Adicionado para notificações de saldo

    init: () => {
        if (!Scratchpad.canvas) return; 

        Scratchpad.ctx = Scratchpad.canvas.getContext('2d');
        
        const raspadinhaCover = document.getElementById('raspadinhaCover');
        const raspadinhaBackground = document.getElementById('raspadinhaBackground');
        const raspadinhaWin = document.getElementById('raspadinhaWin');
        const raspadinhaLose = document.getElementById('raspadinhaLose');
        const raspadinhaBase = document.getElementById('raspadinhaBase'); 

        // Adiciona um timeout para garantir que as imagens tenham tempo de carregar
        setTimeout(() => {
            if (raspadinhaCover.complete && raspadinhaBackground.complete && raspadinhaWin.complete && raspadinhaLose.complete && raspadinhaBase.complete) {
                Scratchpad.resetCanvas(raspadinhaBase, raspadinhaCover);
                Scratchpad.addEventListeners();
                Scratchpad.fetchAndUpdateBalance(); // Chama a função local para atualizar saldo
            } else {
                console.error("Imagens da raspadinha não carregaram completamente.");
                Scratchpad.messageArea.innerText = "Erro ao carregar imagens da raspadinha. Verifique os caminhos e tente novamente.";
                document.getElementById('playScratchBtn').disabled = true;
            }
        }, 100);

        document.getElementById('playScratchBtn').addEventListener('click', Scratchpad.startNewScratch);
        document.getElementById('newScratchBtn').addEventListener('click', Scratchpad.resetGame);
    },

    // Função local para buscar e atualizar o saldo E o estado do botão
    fetchAndUpdateBalance: () => {
        fetch('get_moedas_raspadinha.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error("Erro ao buscar saldo de moedas:", data.error);
                    Scratchpad.moedaBalanceDisplay.innerText = "Erro";
                    document.getElementById('playScratchBtn').disabled = true;
                } else {
                    Scratchpad.moedaBalanceDisplay.innerText = data.moeda_raspadinha;
                    Scratchpad.updatePlayButtonState(); // Atualiza o estado do botão aqui
                }
            })
            .catch(error => {
                console.error("Falha ao buscar saldo de moedas:", error);
                Scratchpad.moedaBalanceDisplay.innerText = "Erro";
                document.getElementById('playScratchBtn').disabled = true;
            });
    },

    updatePlayButtonState: () => {
        const balance = parseInt(Scratchpad.moedaBalanceDisplay.innerText);
        const playBtn = document.getElementById('playScratchBtn');
        if (playBtn) { 
            if (balance >= Scratchpad.cost) {
                playBtn.disabled = false;
                playBtn.innerText = "Raspar Agora!";
                // Esconde notificação se houver saldo
                if(Scratchpad.topNotification) Scratchpad.topNotification.classList.remove('show');
                if(Scratchpad.topNotification) Scratchpad.topNotification.style.display = 'none';
            } else {
                playBtn.disabled = true;
                playBtn.innerText = `Sem Hero Coins!`;
                Scratchpad.showNotification(`Você precisa de Hero Coins. Saldo: ${balance}.`, false);
            }
        }
    },

    // Função local para exibir notificações
    showNotification: (message, isSuccess) => {
        if (!Scratchpad.topNotification) return;
        Scratchpad.topNotification.innerText = message;
        Scratchpad.topNotification.className = 'toast-notification ' + (isSuccess ? 'success' : 'error');
        Scratchpad.topNotification.style.display = 'block';
        Scratchpad.topNotification.classList.add('show');
        setTimeout(() => {
            Scratchpad.topNotification.classList.remove('show');
            Scratchpad.topNotification.style.display = 'none';
        }, 5000);
    },

    resetCanvas: (baseImage, coverImage) => {
        Scratchpad.ctx.clearRect(0, 0, Scratchpad.canvas.width, Scratchpad.canvas.height);
        Scratchpad.ctx.drawImage(baseImage, 0, 0, Scratchpad.canvas.width, Scratchpad.canvas.height);
        Scratchpad.ctx.globalCompositeOperation = 'source-over';
        Scratchpad.ctx.drawImage(coverImage, 0, 0, Scratchpad.canvas.width, Scratchpad.canvas.height);
        Scratchpad.ctx.globalCompositeOperation = 'destination-out';
        
        document.getElementById('playScratchBtn').style.display = 'block';
        document.getElementById('newScratchBtn').style.display = 'none';
        Scratchpad.messageArea.innerText = "";
        Scratchpad.messageArea.className = "message-area";
        document.getElementById('prizeText').innerText = "";
        document.querySelector('.prize-reveal img').style.display = 'none';
    },

    addEventListeners: () => {
        Scratchpad.canvas.addEventListener('mousedown', Scratchpad.startScratching);
        Scratchpad.canvas.addEventListener('mousemove', Scratchpad.scratch);
        Scratchpad.canvas.addEventListener('mouseup', Scratchpad.stopScratching);
        Scratchpad.canvas.addEventListener('mouseleave', Scratchpad.stopScratching);
        Scratchpad.canvas.addEventListener('touchstart', (e) => { e.preventDefault(); Scratchpad.startScratching(e.touches[0]); });
        Scratchpad.canvas.addEventListener('touchmove', (e) => { e.preventDefault(); Scratchpad.scratch(e.touches[0]); });
        Scratchpad.canvas.addEventListener('touchend', Scratchpad.stopScratching);
        Scratchpad.canvas.addEventListener('touchcancel', Scratchpad.stopScratching);
    },

    startScratching: (e) => { Scratchpad.isScratching = true; Scratchpad.scratch(e); },
    scratch: (e) => {
        if (!Scratchpad.isScratching) return;
        const rect = Scratchpad.canvas.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        Scratchpad.ctx.beginPath();
        Scratchpad.ctx.arc(x, y, 20, 0, Math.PI * 2); 
        Scratchpad.ctx.fill();
    },
    stopScratching: () => { Scratchpad.isScratching = false; Scratchpad.checkScratchPercentage(); },
    checkScratchPercentage: () => {
        const imageData = Scratchpad.ctx.getImageData(0, 0, Scratchpad.canvas.width, Scratchpad.canvas.height);
        const pixels = imageData.data;
        let transparentPixels = 0;
        for (let i = 0; i < pixels.length; i += 4) { if (pixels[i + 3] === 0) { transparentPixels++; } }
        const totalPixels = Scratchpad.canvas.width * Scratchpad.canvas.height;
        const percentage = (transparentPixels / totalPixels);
        if (percentage >= Scratchpad.revealThreshold) {
            Scratchpad.canvas.removeEventListener('mousedown', Scratchpad.startScratching);
            Scratchpad.canvas.removeEventListener('mousemove', Scratchpad.scratch);
            Scratchpad.canvas.removeEventListener('mouseup', Scratchpad.stopScratching);
            Scratchpad.canvas.removeEventListener('mouseleave', Scratchpad.stopScratching);
            Scratchpad.canvas.removeEventListener('touchstart', (e) => e.preventDefault());
            Scratchpad.canvas.removeEventListener('touchmove', (e) => e.preventDefault());
            Scratchpad.canvas.removeEventListener('touchend', Scratchpad.stopScratching);
            Scratchpad.canvas.removeEventListener('touchcancel', Scratchpad.stopScratching);
        }
    },
    startNewScratch: () => {
        document.getElementById('playScratchBtn').disabled = true;
        document.getElementById('playScratchBtn').innerText = "Raspando...";
        Scratchpad.sendScratchRequest();
    },
    sendScratchRequest: () => {
        fetch('processa_raspadinha.php')
            .then(response => response.json())
            .then(data => {
                Scratchpad.fetchAndUpdateBalance(); // Atualiza o saldo
                document.getElementById('playScratchBtn').style.display = 'none';
                document.getElementById('newScratchBtn').style.display = 'block';

                const prizeTextElement = document.getElementById('prizeText');
                const prizeRevealDiv = document.querySelector('.prize-reveal');
                const winImage = document.getElementById('raspadinhaWin');
                const loseImage = document.getElementById('raspadinhaLose');
                const raspadinhaBackground = document.getElementById('raspadinhaBackground');

                Scratchpad.ctx.globalCompositeOperation = 'source-over';
                Scratchpad.ctx.drawImage(raspadinhaBackground, 0, 0, Scratchpad.canvas.width, Scratchpad.canvas.height);

                if (data.success) {
                    Scratchpad.messageArea.innerText = data.message;
                    Scratchpad.messageArea.classList.add('success');
                    
                    if (data.ganhou) {
                        prizeTextElement.style.display = 'none';
                        if (winImage.parentNode !== prizeRevealDiv) {
                            prizeRevealDiv.appendChild(winImage);
                        }
                        winImage.style.display = 'block';
                        loseImage.style.display = 'none';
                    } else {
                        prizeTextElement.style.display = 'none';
                        if (loseImage.parentNode !== prizeRevealDiv) {
                            prizeRevealDiv.appendChild(loseImage);
                        }
                        loseImage.style.display = 'block';
                        winImage.style.display = 'none';
                    }
                    if (data.premio.tipo !== 'nada') {
                        prizeTextElement.innerText = `+ ${data.premio.valor} ${data.premio.tipo === 'moeda_normal' ? 'R$' : 'Moedas'}`;
                        prizeTextElement.style.display = 'block';
                    } else {
                        prizeTextElement.innerText = "Tente Novamente!";
                        prizeTextElement.style.display = 'block';
                    }
                } else {
                    Scratchpad.messageArea.innerText = data.message;
                    Scratchpad.messageArea.classList.add('error');
                    Scratchpad.resetGame();
                }
            })
            .catch(error => {
                console.error("Erro na comunicação com o servidor:", error);
                Scratchpad.messageArea.innerText = "Erro ao processar raspadinha. Tente novamente.";
                Scratchpad.messageArea.classList.add('error');
                Scratchpad.resetGame();
            })
            .finally(() => {
                document.getElementById('playScratchBtn').disabled = false;
                document.getElementById('playScratchBtn').innerText = "Raspar Agora!";
            });
    },
    resetGame: () => {
        const raspadinhaBase = document.getElementById('raspadinhaBase');
        const raspadinhaCover = document.getElementById('raspadinhaCover');
        Scratchpad.resetCanvas(raspadinhaBase, raspadinhaCover);
        Scratchpad.addEventListeners(); 
        Scratchpad.fetchAndUpdateBalance(); // Atualiza o saldo
        Scratchpad.updatePlayButtonState();
    }
};

// Lógica para a Página de Roleta
const Roulette = {
    wheel: document.getElementById('wheel'),
    spinBtn: document.getElementById('spinWheelBtn'),
    playAgainBtn: document.getElementById('playAgainBtn'),
    moedaBalanceDisplay: document.getElementById('moeda-especial-balance'), 
    messageArea: document.getElementById('roleta-message'),
    prizeDisplay: document.getElementById('prize-display'),
    cost: 1, // Custo da roleta (deve vir do PHP ou ser fixo)
    topNotification: document.getElementById('top-notification'), // Adicionado para notificações de saldo

    init: () => {
        if (!Roulette.wheel) return; 

        Roulette.spinBtn.addEventListener('click', Roulette.spin);
        Roulette.playAgainBtn.addEventListener('click', Roulette.resetGame);
        
        Roulette.fetchAndUpdateBalance(); // Chama a função local para atualizar saldo
        Roulette.updateSpinButtonState(); // Atualiza o estado do botão ao iniciar
    },

    // Função local para buscar e atualizar o saldo E o estado do botão
    fetchAndUpdateBalance: () => {
        fetch('get_moedas_raspadinha.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error("Erro ao buscar saldo de moedas:", data.error);
                    Roulette.moedaBalanceDisplay.innerText = "Erro";
                    Roulette.spinBtn.disabled = true;
                } else {
                    Roulette.moedaBalanceDisplay.innerText = data.moeda_raspadinha;
                    Roulette.updateSpinButtonState(); // Atualiza o estado do botão aqui
                }
            })
            .catch(error => {
                console.error("Falha ao buscar saldo de moedas:", error);
                Roulette.moedaBalanceDisplay.innerText = "Erro";
                Roulette.spinBtn.disabled = true;
            });
    },

    updateSpinButtonState: () => {
        const balance = parseInt(Roulette.moedaBalanceDisplay.innerText);
        if (balance >= Roulette.cost) {
            Roulette.spinBtn.disabled = false;
            Roulette.spinBtn.innerText = "GIRAR!";
            // Esconde notificação se houver saldo
            if(Roulette.topNotification) Roulette.topNotification.classList.remove('show');
            if(Roulette.topNotification) Roulette.topNotification.style.display = 'none';
        } else {
            Roulette.spinBtn.disabled = true;
            Roulette.spinBtn.innerText = `Sem Hero Coins!`;
            Roulette.showNotification(`Você precisa de Hero Coins. Saldo: ${balance}.`, false);
        }
    },

    // Função local para exibir notificações
    showNotification: (message, isSuccess) => {
        if (!Roulette.topNotification) return;
        Roulette.topNotification.innerText = message;
        Roulette.topNotification.className = 'toast-notification ' + (isSuccess ? 'success' : 'error');
        Roulette.topNotification.style.display = 'block';
        Roulette.topNotification.classList.add('show');
        setTimeout(() => {
            Roulette.topNotification.classList.remove('show');
            Roulette.topNotification.style.display = 'none';
        }, 5000);
    },

    spin: () => {
        Roulette.spinBtn.disabled = true;
        Roulette.spinBtn.innerText = "Girando...";
        Roulette.messageArea.innerText = "";
        Roulette.messageArea.className = "message-area";
        Roulette.prizeDisplay.style.display = 'none';
        if(Roulette.topNotification) Roulette.topNotification.classList.remove('show');
        if(Roulette.topNotification) Roulette.topNotification.style.display = 'none';

        fetch('processa_roleta.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const anguloFinalGraus = data.angulo_parada;
                    Roulette.wheel.style.transition = 'none'; 
                    void Roulette.wheel.offsetWidth; 

                    const currentTransform = window.getComputedStyle(Roulette.wheel).transform;
                    const matrix = new DOMMatrixReadOnly(currentTransform);
                    const currentAngle = Math.atan2(matrix.m12, matrix.m11) * (180 / Math.PI);
                    const normalizedCurrentAngle = (currentAngle % 360 + 360) % 360;

                    const finalRotation = normalizedCurrentAngle + (360 * 10) + (anguloFinalGraus - (anguloFinalGraus % 360)); 

                    Roulette.wheel.style.transition = 'transform 4s cubic-bezier(0.25, 0.1, 0.25, 1)'; 
                    Roulette.wheel.style.transform = `rotate(${finalRotation}deg)`;

                    Roulette.wheel.addEventListener('transitionend', function handler() {
                        Roulette.wheel.removeEventListener('transitionend', handler); 
                        
                        Roulette.wheel.style.transition = 'none';
                        const finalNormalizedAngle = finalRotation % 360;
                        Roulette.wheel.style.transform = `rotate(${finalNormalizedAngle}deg)`;


                        Roulette.messageArea.innerText = data.message;
                        Roulette.messageArea.classList.add(data.ganhou ? 'success' : 'error');
                        Roulette.prizeDisplay.innerText = data.premio.label;
                        Roulette.prizeDisplay.style.display = 'block';

                        Roulette.spinBtn.style.display = 'none';
                        Roulette.playAgainBtn.style.display = 'block';

                        Roulette.fetchAndUpdateBalance(); // Atualiza o saldo após a jogada
                    });

                } else {
                    Roulette.messageArea.innerText = data.message;
                    Roulette.messageArea.classList.add('error');
                    Roulette.resetGame(); 
                    Roulette.fetchAndUpdateBalance(); 
                }
            })
            .catch(error => {
                console.error("Erro na comunicação com o servidor da roleta:", error);
                Roulette.messageArea.innerText = "Erro ao comunicar com o servidor. Tente novamente.";
                Roulette.messageArea.classList.add('error');
                Roulette.resetGame();
            })
            .finally(() => {
                Roulette.spinBtn.disabled = false;
                Roulette.spinBtn.innerText = "GIRAR!";
            });
    },

    resetGame: () => {
        Roulette.spinBtn.style.display = 'block';
        Roulette.playAgainBtn.style.display = 'none';
        Roulette.messageArea.innerText = "";
        Roulette.messageArea.className = "message-area";
        Roulette.prizeDisplay.style.display = 'none';
        Roulette.updateSpinButtonState();
    }
};

// Lógica para a Página de Escolha de Caixa
const BoxGame = {
    boxesGrid: document.querySelector('.boxes-grid'),
    playAgainBtn: document.getElementById('playAgainBtn'),
    moedaBalanceDisplay: document.getElementById('moeda-especial-balance'),
    messageArea: document.getElementById('caixa-message'),
    cost: 1, // Custo do jogo de caixas
    topNotification: document.getElementById('top-notification'), // Adicionado para notificações de saldo

    imgClosedBox: './img/caixa_fechada.png', 

    init: () => {
        if (!BoxGame.boxesGrid) return; 

        BoxGame.playAgainBtn.addEventListener('click', BoxGame.resetGame);
        
        BoxGame.fetchAndUpdateBalance(); // Chama a função local para atualizar saldo
        BoxGame.renderBoxes(); // Desenha as caixas no ecrã
    },

    // Função local para buscar e atualizar o saldo E o estado do botão
    fetchAndUpdateBalance: () => {
        fetch('get_moedas_raspadinha.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error("Erro ao buscar saldo de moedas:", data.error);
                    BoxGame.moedaBalanceDisplay.innerText = "Erro";
                    BoxGame.disableBoxes(true);
                } else {
                    BoxGame.moedaBalanceDisplay.innerText = data.moeda_raspadinha;
                    BoxGame.updatePlayButtonState(); // Atualiza o estado do botão aqui
                }
            })
            .catch(error => {
                console.error("Falha ao buscar saldo de moedas:", error);
                BoxGame.moedaBalanceDisplay.innerText = "Erro";
                BoxGame.disableBoxes(true);
            });
    },

    updatePlayButtonState: () => {
        const balance = parseInt(BoxGame.moedaBalanceDisplay.innerText);
        if (balance >= BoxGame.cost) {
            BoxGame.disableBoxes(false);
            BoxGame.messageArea.innerText = "Escolha uma caixa para tentar a sorte!";
            BoxGame.messageArea.classList.remove('error');
            // Esconde notificação se houver saldo
            if(BoxGame.topNotification) BoxGame.topNotification.classList.remove('show');
            if(BoxGame.topNotification) BoxGame.topNotification.style.display = 'none';
        } else {
            BoxGame.disableBoxes(true);
            BoxGame.messageArea.innerText = `Moedas insuficientes (${BoxGame.cost} necessárias)`;
            BoxGame.messageArea.classList.add('error');
            BoxGame.showNotification(`Você precisa de Hero Coins. Saldo: ${balance}.`, false);
        }
    },

    // Função local para exibir notificações
    showNotification: (message, isSuccess) => {
        if (!BoxGame.topNotification) return;
        BoxGame.topNotification.innerText = message;
        BoxGame.topNotification.className = 'toast-notification ' + (isSuccess ? 'success' : 'error');
        BoxGame.topNotification.style.display = 'block';
        BoxGame.topNotification.classList.add('show');
        setTimeout(() => {
            BoxGame.topNotification.classList.remove('show');
            BoxGame.topNotification.style.display = 'none';
        }, 5000);
    },

    renderBoxes: () => {
        BoxGame.boxesGrid.innerHTML = ''; 
        for (let i = 0; i < 5; i++) {
            const boxItem = document.createElement('div');
            boxItem.className = 'box-item clickable'; 
            boxItem.dataset.index = i;
            boxItem.innerHTML = `
                <div class="box-inner">
                    <div class="box-front">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="box-back">
                        <i class="prize-icon"></i>
                        <span class="prize-label"></span>
                    </div>
                </div>
            `;
            boxItem.addEventListener('click', BoxGame.chooseBox);
            BoxGame.boxesGrid.appendChild(boxItem);
        }
        BoxGame.messageArea.innerText = "Escolha uma caixa para tentar a sorte!";
        BoxGame.messageArea.className = "message-area";
        BoxGame.playAgainBtn.style.display = 'none';
    },

    disableBoxes: (disable) => {
        const boxes = document.querySelectorAll('.box-item');
        boxes.forEach(box => {
            if (disable) {
                box.classList.remove('clickable');
                box.removeEventListener('click', BoxGame.chooseBox);
                box.style.cursor = 'not-allowed';
            } else {
                box.classList.add('clickable');
                box.addEventListener('click', BoxGame.chooseBox);
                box.style.cursor = 'pointer';
            }
        });
    },

    chooseBox: (event) => {
        BoxGame.disableBoxes(true); 
        const chosenBox = event.currentTarget;
        const boxInner = chosenBox.querySelector('.box-inner');
        const prizeIconElement = chosenBox.querySelector('.prize-icon');
        const prizeLabelElement = chosenBox.querySelector('.prize-label');
        
        const boxIndex = chosenBox.dataset.index;

        BoxGame.messageArea.innerText = "Abrindo caixa...";
        BoxGame.messageArea.className = "message-area";

        fetch('processa_caixa.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ boxIndex: boxIndex })
        })
        .then(response => response.json())
        .then(data => {
            BoxGame.fetchAndUpdateBalance(); // Atualiza o saldo
            BoxGame.playAgainBtn.style.display = 'block';

            if (data.success) {
                prizeIconElement.className = `prize-icon ${data.premio.icon}`;
                prizeIconElement.style.color = data.premio.color;
                prizeLabelElement.innerText = data.premio.label;

                boxInner.classList.add('flipped');

                boxInner.addEventListener('transitionend', function handler() {
                    boxInner.removeEventListener('transitionend', handler);
                    
                    if (data.ganhou) {
                        chosenBox.classList.add('winning');
                        BoxGame.messageArea.innerText = data.message;
                        BoxGame.messageArea.classList.add('success');
                    } else {
                        chosenBox.classList.add('losing');
                        BoxGame.messageArea.innerText = data.message;
                        BoxGame.messageArea.classList.add('error');
                    }
                }, {once: true});
                
            } else {
                BoxGame.messageArea.innerText = data.message;
                BoxGame.messageArea.classList.add('error');
            }
        })
        .catch(error => {
            console.error("Erro na comunicação com o servidor do jogo de caixas:", error);
            BoxGame.messageArea.innerText = "Erro ao comunicar com o servidor. Tente novamente.";
            BoxGame.messageArea.classList.add('error');
        })
        .finally(() => {
        });
    },

    resetGame: () => {
        BoxGame.renderBoxes();
        BoxGame.fetchAndUpdateBalance(); 
        BoxGame.playAgainBtn.style.display = 'none';
    }
};


// Chamadas de inicialização para as páginas de jogo
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('scratchCanvas')) {
        Scratchpad.init();
    }
    if (document.getElementById('wheel')) {
        Roulette.init();
    }
    if (document.querySelector('.boxes-grid')) {
        BoxGame.init();
    }
});