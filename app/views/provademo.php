<?php
// Configuração de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulado Demo - SimulaEtec</title>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  
  <!-- Adicionando a fonte Poppins do Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* Definindo Poppins como fonte padrão para toda a página */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    /* INSTRUÇÕES DA PROVA - ESTILO BÁSICO */
    .instrucoes-prova {
        background-color: #f8f9fa;
        border: 1px solid #7541FA;
        border-radius: 8px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .instrucoes-prova h3 {
        color: #7541FA;
        margin-bottom: 15px;
        font-size: 1.2rem;
        font-weight: 600;
        text-align: center;
    }

    .instrucoes-prova p {
        margin-bottom: 15px;
        line-height: 1.5;
        color: #2c3e50;
    }

    .instrucoes-prova ol {
        padding-left: 20px;
        margin-bottom: 15px;
    }

    .instrucoes-prova li {
        margin-bottom: 8px;
        line-height: 1.4;
        color: #2c3e50;
    }

    .boa-sorte {
        text-align: center;
        font-weight: 600;
        color: #7541FA;
        margin-top: 10px;
    }

    /* Apenas os estilos específicos para as questões integradas */
    .question-container {
      margin-bottom: 30px;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      color: #000000;
    }

    .question-text {
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 20px;
      white-space: pre-line;
      color: #2c3e50;
    }

    .alternatives-form {
      margin-top: 15px;
      padding: 15px;
      background-color: rgba(116, 65, 250, 0.05);
      border-radius: 5px;
      border-left: 4px solid #7541FA;
    }

    .alternative-option {
      margin: 10px 0;
      padding: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      display: flex;
      align-items: flex-start;
    }

    .alternative-option:hover {
      background-color: rgba(116, 65, 250, 0.1);
    }

    .alternative-option input[type="radio"] {
      margin-right: 12px;
      transform: scale(1.2);
      margin-top: 2px;
      flex-shrink: 0;
    }

    .alternative-option label {
      cursor: pointer;
      font-size: 15px;
      line-height: 1.4;
      display: block;
      flex-grow: 1;
      color: #2c3e50;
    }

    .question-image {
      max-width: 100%;
      height: auto;
      margin: 15px 0;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .no-answer {
      font-style: italic;
      color: #7f8c8d;
      text-align: center;
      padding: 20px;
    }

    /* Ajustes específicos para o layout da prova */
    .scrollable-content {
      margin-top: 80px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
      border-radius: 10px;
      padding: 20px;
      background-color: white;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      min-height: calc(100vh - 100px);
    }

    .post-section {
      height: auto;
      width: auto;
      margin-bottom: 40px;
    }

    /* Ajuste do botão de enviar respostas */
    .submit-btn {
      display: none; /* Inicialmente oculto */
      width: 200px;
      margin: 40px auto;
      padding: 12px 20px;
      background-color: #44c025;
      color: #faf8f8;
      border: none;
      border-radius: 5px;
      font-family: 'Poppins', sans-serif;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .submit-btn:hover {
      background-color: #3aa320;
      color: #ffffff;
    }

    .start-btn {
      display: block;
      width: 200px;
      margin: 30px auto;
      padding: 12px;
      background-color: #7541FA;
      color: #ffffff;
      border: none;
      border-radius: 25px;
      font-family: 'Poppins', sans-serif;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .start-btn:hover {
      background-color: #6338d9;
    }

    /* Timer adjustments */
    .timer-box {
      width: 130px;
      height: 60px;
      position: fixed;
      top: 90px;
      right: 15px;
      font-weight: bold;
      font-size: x-large;
      color: #42258C;
      padding: 10px;
      border-radius: 8px;
      transition: color 0.3s ease;
      z-index: 90;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    #timer {
      font-weight: bold;
      font-size: x-large;
      color: #42258C;
      transition: color 0.3s ease;
    }

    .box {
      margin-left: 0;
      text-align: center;
    }

    .box h2 {
      color: #42258C;
      margin-left: 8px;
    }

    .box h1 {
      font-family: 'Poppins', sans-serif;
      color: #42258C;
    }

    /* Título da prova */
    .prova-title {
      text-align: center;
      margin-bottom: 20px;
      padding: 20px;
      color: #7541FA;
      border-radius: 10px;
    }

    .prova-title h1 {
      font-size: 2.2rem;
      margin: 0;
      font-weight: bold;
      color: #7541FA;
    }

    .prova-title p {
      font-size: 1.1rem;
      margin: 10px 0 0 0;
      opacity: 0.9;
      color: #7541FA;
    }

    /* Container para centralizar o botão */
    .button-container {
      text-align: center;
      margin: 20px 0;
    }

    /* Estilos para o relatório */
    #relatorio-container {
      background: #f8f9fa;
      border: 2px solid #7541FA;
      border-radius: 10px;
      padding: 20px;
      margin: 20px 0;
      color: #333;
      font-family: 'Courier New', monospace;
      font-size: 14px;
      line-height: 1.4;
      white-space: pre-wrap;
      max-height: 500px;
      overflow-y: auto;
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      setTimeout(function() {
        document.documentElement.classList.add('css-loaded');
      }, 100);
    });
  </script>

</head>

<body>

  <div class="timer-box">
    <div id="timer" class="timer-display animate-onload">00:00:00</div>
  </div>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="scrollable-content animate-onload">
    <!-- TÍTULO DA PROVA -->
    <div class="prova-title">
      <h1>SIMULADO DEMO 1º SEMESTRE 2025</h1>
    </div>

    <!-- DIV COM AS INSTRUÇÕES DA PROVA -->
    <div class="instrucoes-prova">
      <h3>INSTRUÇÕES DA PROVA</h3>
      <p><strong>Prezado(a) candidato(a):</strong><br>
      Antes de iniciar a prova, leia atentamente as instruções a seguir para iniciar o Exame.</p>
      
      <ol>
        <li>Esta prova contém 50 (cinquenta) questões em forma de teste.</li>
        <li>A prova terá duração de 4 (quatro) horas.</li>
        <li>Cada questão contém 5 (cinco) alternativas (A, B, C, D, E) das quais somente uma atende às condições do enunciado.</li>
        <li>Após iniciar a prova não reinicie a página.</li>
        <li>Após enviar as repostas você será redirecionado para página de perfil e poderá ver suas estatísticas.</li>
      </ol>
      
      <p class="boa-sorte">Boa sorte.</p>
    </div>

    <!-- Container para o botão iniciar -->
    <div class="button-container">
      <button id="start-btn" class="start-btn">Iniciar Prova</button>
    </div>

    <section class="post-section" id="questions-container"></section>
    <button id="enviar-respostas" class="submit-btn">Enviar Respostas</button>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const questionsContainer = document.getElementById('questions-container');
      const submitBtn = document.getElementById('enviar-respostas');
      const startBtn = document.getElementById('start-btn');
      const timerDisplay = document.getElementById('timer');

      // Lista de questões - APENAS 5 QUESTÕES (igual à anterior)
      const questions = [
        {
          text: `Questão 01
          As plantas proporcionam uma infinidade de benefícios que são essenciais para a manutenção
          da vida na Terra, como a produção de alimentos e de oxigênio. 
          Além disso, são fontes de matéria-prima para a indústria, uma vez que são utilizadas 
          para a produção de biocombustíveis e de remédios. Outro papel fundamental das plantas 
          é o controle da dinâmica da água na Terra e da temperatura do planeta. 
          Compreender suas funções vitais é importante para promover esforços de conservação do 
          meio ambiente.
          Em relação ao cultivo de plantas, uma ação que devemos adotar é`,
          alternatives: [
            "Evitar adubar a terra, a fim de impedir o excesso de nutrientes tóxicos e a proliferação tanto de pragas quanto de plantas daninhas.",
            "Permitir que lesmas e caramujos cresçam entre as plantas, a fim de estimular a polinização das flores e a formação dos frutos.",
            "Utilizar a quantidade certa de água para cada tipo de planta, a fim de impedir que o solo fique encharcado e as raízes não consigam respirar.",
            "Evitar o uso de qualquer tipo de controle biológico, a fim de impedir a proliferação de pragas e insetos transmissores de doenças.",
            "Optar por locais bem ventilados, a fim de impedir a evaporação da água do solo, o que facilita a condução de seiva pelos vasos das plantas."
          ],
          requiresAnswer: true
        },
        {
          text: `Questão 02
            Segundo a Organização das Nações Unidas para Alimentação e Agricultura (FAO), 
            na história da humanidade, das 30 mil espécies de plantas comestíveis, 
            somente de 6 a 7 mil espécies foram cultivadas para produzir alimentos. Atualmente, usamos apenas 170 culturas em uma escala comercial significativa, no entanto, dependemos somente de 30 delas para nos fornecer as calorias e os nutrientes de que precisamos todos os dias. Geralmente, 60 % das calorias vegetais da dieta humana são provenientes de três grãos – arroz, milho e trigo – que não fornecem as doses necessárias de vitaminas e minerais. Além disso, a monocultura desses grãos pode provocar a degradação do solo, acarretando o esgotamento de seus nutrientes e, consequentemente, o empobrecimento nutricional. Por outro lado, existem milhares de culturas que foram esquecidas ou subutilizadas e que nunca entraram no mercado mundial. Isso ocorre talvez pelo fato de terem sido cultivadas em pequenas áreas geográficas, ou terem baixo rendimento, ou ainda porque não foram devidamente pesquisadas.
            Baseando-se no texto, é correto afirmar que`,
          alternatives: [
            "A totalidade das espécies de plantas comestíveis conhecidas foi cultivada, desenvolvida e usada comercialmente, ao longo do tempo, para a produção de alimento.",
            "Dependemos, atualmente, de todas as culturas usadas em escala comercial para conseguirmos obter as calorias e os nutrientes de que precisamos todos os dias.",
            "As culturas atuais de arroz, trigo e milho, fornecem às pessoas todas as calorias vegetais necessárias à sobrevivência e oferecem todos os tipos de minerais e vitaminas essenciais à dieta humana.",
            "O cultivo de uma mesma espécie em uma determinada área está associado a diversos impactos ambientais, como o empobrecimento do solo e o desenvolvimento de doenças ou pragas.",
            "As culturas esquecidas ou subutilizadas, apesar de terem sido muito pesquisadas e apresentarem elevado rendimento de produção, não foram produzidas e comercializadas em escala global."
          ],
          requiresAnswer: true
        },
        {
          text: `Questão 03
          Há dez mil anos, o trigo era apenas uma gramínea silvestre, confinada a uma pequena região do
                Oriente Médio. Em apenas alguns milênios, estava crescendo no mundo inteiro. Em áreas como
                as Grandes Planícies da América do Norte, onde não crescia um único pé de trigo há 10 mil anos,
                hoje podemos caminhar por centenas de quilômetros sem encontrar nenhuma outra planta.
                Atualmente, o trigo cobre 2,25 milhões de quilômetros quadrados da superfície do globo, quase
                10 vezes o tamanho da Grã-Bretanha.
                O trigo não gostava de rochas e pedregulhos, nem de dividir espaço, água e nutrientes com outras
                plantas, por isso os seres humanos tiveram que dedicar cada vez mais esforços para seu cultivo.
                Sobre o cereal mencionado no texto, é correto afirmar que é`,
          alternatives: [
            "O principal produto agrícola plantado na região Centro-Oeste do Brasil.",
            "Na Grã-Bretanha onde se encontra a maior área plantada do planeta.",
            "O principal produto de exportação dos países do Oriente Médio.",
            "Plantado em larga escala nos Estados Unidos e no Canadá.",
            "Cultivado nos desertos rochosos da Europa e da África."
          ],
          requiresAnswer: true
        },
        {
          text: `Questão 04
          A sigla PANCs significa Plantas Alimentícias Não Convencionais, ou seja, espécies já conhecidas,
                  mas que não são popularmente consumidas. Acredita-se que o Brasil tenha, aproximadamente,
                  10 mil espécies de plantas com potencial de uso alimentar.
                  Elas são uma excelente alternativa de alimentação sustentável, já que atendem à demanda por
                  nutrientes que suprem as necessidades humanas. No entanto, os estudos e os cultivos dessas
                  espécies ainda não são amplamente desenvolvidas.
                  Infelizmente, essas plantas ainda não são produzidas em larga escala. Isso poderia ajudar a
                  combater a fome, por exemplo.
                  O que se sabe é que essas espécies são rústicas, propagadas por mudas ou sementes e resistentes
                  a doenças e pragas.
                  Além disso, as PANCs, geralmente hortaliças, têm como característica a boa adaptação climática e
                  a grande eficiência na absorção de nutrientes.
                  Atualmente, PANCs são cultivadas por pequenas comunidades agrícolas brasileiras, muitas vezes
                  para consumo próprio.
                  De acordo com o texto, é correto afirmar que`,
          alternatives: [
            "As PANCs não permitem uma alimentação adequada ao ser humano.",
            "A utilização das PANCs tem potencial para minimizar o problema da fome.",
            "A pouca resistência às pragas é um empecilho ao cultivo das PANCs.",
            "As PANCs não suportam as condições climáticas brasileiras.",
            "A grande produção de PANCs torna o Brasil exportador desse alimento."
          ],
          requiresAnswer: true
        },
        {
          text: `Questão 05
          Leia o texto e assinale a alternativa que completa correta e respectivamente os espaços numerados.
          Sócrates não tomou um pingado1 com Platão. Cleópatra e Júlio César jamais marcaram um date2 num café
          de Alexandria. A humanidade só conheceu o café bem depois. Hoje, ele é um dos mais valiosos produtos
          primários comercializados no mundo, tanto que, em 2022, foi produzido um total de 171,7 milhões de sacas
          desse grão.
          É curioso observar que cada saca de café verde tem 60 kg e rende somente 48 kg de café torrado,
          ou seja, o café perde cerca de I% de sua massa durante o processo de torrefação. Deste
          modo, é possível estimar que, para produzir uma tonelada de café torrado, são necessárias,
          no mínimo, II sacas de café verde.
          Considere os números das alternativas I e II, respectivamente.`,
          alternatives: [
            "12 21",
            "12 35",
            "20 35",
            "20 21",
            "21 35"
          ],
          requiresAnswer: true
        }
      ];

      // Classe Timer
      class Timer {
        constructor(displayElement) {
          this.display = displayElement;
          this.totalTime = 1800; // 30 minutos para 5 questões
          this.initialTime = this.totalTime;
          this.interval = null;
          this.timeExpired = false;
        }

        start() {
          if (!this.interval) {
            this.interval = setInterval(() => this.update(), 1000);
          }
        }

        stop() {
          clearInterval(this.interval);
          this.interval = null;
        }

        update() {
          const hours = Math.floor(this.totalTime / 3600);
          const minutes = Math.floor((this.totalTime % 3600) / 60);
          const seconds = this.totalTime % 60;

          this.display.textContent =
            `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

          const percentage = this.totalTime / this.initialTime;

          if (percentage <= 0.1) {
            this.display.style.color = "red";
          } else if (percentage <= 0.5) {
            this.display.style.color = "orange";
          } else {
            this.display.style.color = "#42258C";
          }

          if (this.totalTime <= 0 && !this.timeExpired) {
            this.timeExpired = true;
            this.stop();
            this.display.textContent = "Tempo excedido";
            this.display.style.color = "red";
          } else {
            this.totalTime--;
          }
        }

        reset() {
          this.stop();
          this.totalTime = this.initialTime;
          this.timeExpired = false;
          this.display.style.color = "#42258C";
          this.update();
        }
      }

      // Classe para construir questões com formulários integrados
      class IntegratedQuestionBuilder {
        constructor(questions) {
          this.questions = questions;
        }

        buildQuestions(container) {
          this.questions.forEach((question, index) => {
            const questionElement = document.createElement('div');
            questionElement.classList.add('question-container');
            questionElement.dataset.questao = index + 1;

            // Adiciona texto da questão
            if (question.text) {
              const textElement = document.createElement('div');
              textElement.classList.add('question-text');
              textElement.innerHTML = question.text.replace(/\n/g, '<br>');
              questionElement.appendChild(textElement);
            }

            // Adiciona formulário de alternativas se necessário
            if (question.requiresAnswer && question.alternatives) {
              const formSection = document.createElement('div');
              formSection.classList.add('alternatives-form');

              const form = document.createElement('form');
              form.id = `form-questao-${index + 1}`;
              form.classList.add('alternative-answers');

              question.alternatives.forEach((alternative, altIndex) => {
                const optionLetter = String.fromCharCode(65 + altIndex); // A, B, C, D, E

                const optionElement = document.createElement('div');
                optionElement.classList.add('alternative-option');

                const input = document.createElement('input');
                input.type = 'radio';
                input.id = `option-${index + 1}-${altIndex}`;
                input.name = `answer-${index + 1}`;
                input.value = optionLetter;

                const label = document.createElement('label');
                label.setAttribute('for', input.id);

                // Cria o texto da alternativa com a letra em negrito
                const alternativeText = document.createElement('span');
                alternativeText.classList.add('alternative-text');
                alternativeText.innerHTML = `<strong>(${optionLetter})</strong> ${alternative}`;

                label.appendChild(alternativeText);
                optionElement.appendChild(input);
                optionElement.appendChild(label);
                form.appendChild(optionElement);
              });

              formSection.appendChild(form);
              questionElement.appendChild(formSection);
            }

            container.appendChild(questionElement);
          });
        }
      }

      // Classe principal do Simulado
      class SimuladoManager {
        constructor(questions, container, submitButton, startButton, timer) {
          this.questions = questions;
          this.container = container;
          this.submitButton = submitButton;
          this.startButton = startButton;
          this.timer = timer;
          this.questionBuilder = new IntegratedQuestionBuilder(questions);
          this.respostas = [];
          this.started = false;
        }

        init() {
          this.renderFirstQuestionOnly();
          this.setupEventListeners();
        }

        renderFirstQuestionOnly() {
          this.container.innerHTML = '';
          this.submitButton.style.display = 'none';
        }

        startSimulado() {
          if (this.started) return;

          this.started = true;
          this.startButton.style.display = 'none';
          this.submitButton.style.display = 'block';
          this.container.innerHTML = '';
          this.questionBuilder.buildQuestions(this.container);
          this.timer.start();
        }

        setupEventListeners() {
          this.submitButton.addEventListener('click', () => this.processarRespostas());
          this.startButton.addEventListener('click', () => this.startSimulado());
        }

        processarRespostas() {
          this.respostas = [];
          let questaoRealNumero = 1;
          let algumaNaoRespondida = false;

          // Resetar bordas vermelhas
          document.querySelectorAll('.question-container').forEach(element => {
            element.style.border = '';
            element.style.padding = '';
          });

          // Coletar respostas - VERIFICA SE TODAS AS 5 FORAM RESPONDIDAS
          this.questions.forEach((question, index) => {
            if (question.requiresAnswer) {
              const formId = `form-questao-${index + 1}`;
              const form = document.getElementById(formId);
              let resposta = '';

              if (form) {
                const checkedInput = form.querySelector('input[type="radio"]:checked');
                resposta = checkedInput ? checkedInput.value : '';
              }

              if (resposta === '') {
                algumaNaoRespondida = true;
                const questionElement = document.querySelector(`[data-questao="${index + 1}"]`);
                if (questionElement) {
                  questionElement.style.border = '2px solid red';
                  questionElement.style.padding = '18px';
                }
              }

              this.respostas.push({
                questao: questaoRealNumero,
                resposta: resposta
              });

              questaoRealNumero++;
            }
          });

          // VERIFICA SE TODAS AS 5 QUESTÕES FORAM RESPONDIDAS
          if (algumaNaoRespondida) {
            alert('Por favor, responda todas as 5 questões antes de enviar.');
            return;
          }

          // Mostrar loading
          this.submitButton.disabled = true;
          this.submitButton.textContent = "Enviando...";
          this.submitButton.style.opacity = "0.6";

          // Processar localmente (sem backend)
          this.processarLocalmente();
        }

        // Processar localmente (fallback)
        processarLocalmente() {
          this.submitButton.disabled = true;
          this.submitButton.textContent = "Respostas Enviadas";
          this.submitButton.style.opacity = "0.6";

          const correcaoSimulada = this.simularCorrecao(this.respostas);
          this.gerarRelatorioCompleto(correcaoSimulada);
          
          alert('Relatório gerado localmente com sucesso!');
        }

        // Função para simular correção
        simularCorrecao(respostas) {
          const alternativasCorretas = ['C', 'D', 'D', 'B', 'D'];
          
          return respostas.map((resposta, index) => {
            const respostaCorreta = alternativasCorretas[index] || 'A';
            const acertou = resposta.resposta === respostaCorreta;
            
            return {
              questao: resposta.questao,
              resposta_usuario: resposta.resposta || 'Não respondida',
              resposta_correta: respostaCorreta,
              acertou: acertou
            };
          });
        }

        // Função para gerar relatório completo
        gerarRelatorioCompleto(correcao) {
          const totalQuestoes = correcao.length;
          const acertos = correcao.filter(c => c.acertou).length;
          const erros = correcao.filter(c => !c.acertou).length;
          const percentualAcertos = ((acertos / totalQuestoes) * 100).toFixed(1);
          
          let relatorio = "===== RELATÓRIO DO SIMULADO DEMO =====\n\n";
          relatorio += `Data: ${new Date().toLocaleDateString('pt-BR')}\n`;
          relatorio += `Hora: ${new Date().toLocaleTimeString('pt-BR')}\n`;
          relatorio += `Semestre: 1º semestre/2025\n`;
          relatorio += `Tempo utilizado: ${this.formatarTempo(this.timer.initialTime - this.timer.totalTime)}\n`;
          relatorio += `Tempo restante: ${this.formatarTempo(this.timer.totalTime)}\n\n`;
          
          relatorio += "📊 ESTATÍSTICAS GERAIS\n";
          relatorio += "---------------------------------\n";
          relatorio += `Total de questões: ${totalQuestoes}\n`;
          relatorio += `Acertos: ${acertos}\n`;
          relatorio += `Erros: ${erros}\n`;
          relatorio += `Percentual de acertos: ${percentualAcertos}%\n\n`;
          
          relatorio += "📝 DETALHAMENTO POR QUESTÃO\n";
          relatorio += "---------------------------------\n";
          relatorio += "Questão | Sua Resposta | Resposta Correta | Status\n";
          relatorio += "--------|--------------|------------------|--------\n";

          correcao.forEach(item => {
            const status = item.acertou ? '✅ ACERTOU' : '❌ ERROU';
            relatorio += `${item.questao.toString().padEnd(7)} | ${item.resposta_usuario.padEnd(12)} | ${item.resposta_correta.padEnd(16)} | ${status}\n`;
          });

          relatorio += "\n=========================================\n";
          relatorio += "SimulaEtec - Versão Demo\n";
          relatorio += "=========================================\n";

          this.exibirRelatorio(relatorio, {
            correcao: correcao,
            acertos: acertos,
            erros: erros,
            percentual: percentualAcertos,
            total_questoes: totalQuestoes
          });
        }

        // Função auxiliar para formatar tempo
        formatarTempo(segundos) {
          const horas = Math.floor(segundos / 3600);
          const minutos = Math.floor((segundos % 3600) / 60);
          const segs = segundos % 60;
          return `${horas.toString().padStart(2, '0')}:${minutos.toString().padStart(2, '0')}:${segs.toString().padStart(2, '0')}`;
        }

        // Função para exibir relatório na página
        exibirRelatorio(relatorio, dados) {
          let container = document.getElementById("relatorio-container");
          
          if (!container) {
            container = document.createElement("div");
            container.id = "relatorio-container";
            container.style.cssText = `
                background: #f8f9fa;
                border: 2px solid #7541FA;
                border-radius: 10px;
                padding: 20px;
                margin: 20px 0;
                color: #333;
                font-family: 'Courier New', monospace;
                font-size: 14px;
                line-height: 1.4;
                white-space: pre-wrap;
                max-height: 500px;
                overflow-y: auto;
            `;

            const submitBtn = document.getElementById('enviar-respostas');
            submitBtn.insertAdjacentElement('afterend', container);
          }

          container.textContent = relatorio;
          this.adicionarBotoesAcao(container, relatorio, dados);
        }

        // Função para adicionar botões de ação
        adicionarBotoesAcao(container, relatorio, dados) {
          const botoesContainer = document.createElement('div');
          botoesContainer.style.cssText = `
              display: flex;
              gap: 10px;
              margin-top: 15px;
              justify-content: center;
              flex-wrap: wrap;
          `;

          const btnDownload = this.criarBotao('📄 Baixar Relatório', 'primary', () => {
            this.baixarRelatorio(relatorio);
          });

          const btnNovoSimulado = this.criarBotao('🔄 Novo Simulado', 'secondary', () => {
            window.location.reload();
          });

          botoesContainer.appendChild(btnDownload);
          botoesContainer.appendChild(btnNovoSimulado);

          container.appendChild(botoesContainer);
        }

        // Função para criar botões estilizados
        criarBotao(texto, tipo, onClick) {
          const btn = document.createElement('button');
          btn.textContent = texto;
          btn.style.cssText = `
              padding: 10px 15px;
              border: none;
              border-radius: 5px;
              cursor: pointer;
              font-family: 'Poppins', sans-serif;
              font-size: 14px;
              transition: all 0.3s ease;
          `;

          const cores = {
              primary: { bg: '#7541FA', color: '#fff', hover: '#6338d9' },
              success: { bg: '#28a745', color: '#fff', hover: '#218838' },
              secondary: { bg: '#6c757d', color: '#fff', hover: '#545b62' }
          };

          const cor = cores[tipo] || cores.primary;
          btn.style.backgroundColor = cor.bg;
          btn.style.color = cor.color;

          btn.addEventListener('mouseenter', () => {
              btn.style.backgroundColor = cor.hover;
          });

          btn.addEventListener('mouseleave', () => {
              btn.style.backgroundColor = cor.bg;
          });

          btn.addEventListener('click', onClick);
          return btn;
        }

        // Função para baixar relatório
        baixarRelatorio(relatorio) {
          const blob = new Blob([relatorio], { type: "text/plain;charset=utf-8" });
          const link = document.createElement("a");
          link.href = URL.createObjectURL(blob);
          link.download = `relatorio_simulado_demo_${new Date().toISOString().split('T')[0]}.txt`;
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
        }
      }

      // Inicialização
      const timer = new Timer(timerDisplay);
      const simulado = new SimuladoManager(
        questions,
        questionsContainer,
        submitBtn,
        startBtn,
        timer
      );
      simulado.init();
    });
  </script>
</body>

</html>