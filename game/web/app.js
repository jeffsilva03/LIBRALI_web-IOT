// Importar Firebase
import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js';
import { getFirestore, doc, setDoc, onSnapshot } from 'https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js';

// Configurações do Firebase 
const firebaseConfig = {
  apiKey: "AIzaSyCZlc24_jCeO12jTocS-PHUYAPmU_VZxTM",
  authDomain: "librali-5991d.firebaseapp.com",
  projectId: "librali-5991d",
  storageBucket: "librali-5991d.firebasestorage.app",
  messagingSenderId: "998242378398",
  appId: "1:998242378398:web:1bea18c331fee60e93518f"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const db = getFirestore(app);

// Referência do documento do jogo Librali
const gameStateDoc = doc(db, 'libraliGame', 'currentSession');

window.updateGameState = async (gameData) => {
    try {
        await setDoc(gameStateDoc, {
            ...gameData,
            timestamp: new Date()
        });
        console.log('Estado do jogo atualizado:', gameData);
    } catch (error) {
        console.error('Erro ao salvar estado do jogo:', error);
        alert('Erro ao salvar estado do jogo!');
    }
};

window.setColor = async (color) => {
    try {
        await setDoc(gameStateDoc, {
            color: color,
            timestamp: new Date(),
            gameStatus: 'manual'
        });
        console.log(`Cor do smartwatch alterada para: ${color}`);
    } catch (error) {
        console.error('Erro ao alterar cor:', error);
        alert('Erro ao alterar cor do smartwatch!');
    }
};


window.simulateAnswer = async (isCorrect) => {
    try {
        const color = isCorrect ? 'green' : 'red';
        await setDoc(gameStateDoc, {
            color: color,
            isCorrect: isCorrect,
            questionNumber: Math.floor(Math.random() * 5) + 1,
            score: Math.floor(Math.random() * 1000),
            questionsAnswered: Math.floor(Math.random() * 5) + 1,
            totalQuestions: 5,
            timestamp: new Date(),
            gameStatus: 'testing'
        });
        console.log(`Resposta simulada: ${isCorrect ? 'CORRETA' : 'INCORRETA'}`);
    } catch (error) {
        console.error('Erro ao simular resposta:', error);
    }
};

// Escutar mudanças em tempo real
onSnapshot(gameStateDoc, (doc) => {
    const statusDiv = document.getElementById('status');
    
    if (doc.exists()) {
        const data = doc.data();
        console.log('📱 Estado do jogo atualizado:', data);
        
        if (statusDiv) {
            let statusText = '';
            let statusClass = 'status';
            
            if (data.gameStatus === 'finished') {
                statusText = `🎉 Jogo Finalizado! Pontuação: ${data.score || 0}`;
                statusClass += ' finished';
            } else if (data.isCorrect !== undefined) {
                statusText = `${data.isCorrect ? '✅ Acertou!' : '❌ Errou!'} Pergunta ${data.questionNumber}/${data.totalQuestions} - Pontos: ${data.score || 0}`;
                statusClass += data.isCorrect ? ' correct' : ' incorrect';
            } else if (data.color) {
                statusText = `Status: ${data.color === 'red' ? 'Vermelho' : data.color === 'green' ? 'Verde' : 'Azul'}`;
                statusClass += ` ${data.color}`;
            } else {
                statusText = 'Librali Game - Aguardando...';
            }
            
            statusDiv.textContent = statusText;
            statusDiv.className = statusClass;
        }
        
        // Atualizar indicador de conexão se existir
        const connectionStatus = document.getElementById('connectionStatus');
        if (connectionStatus) {
            connectionStatus.textContent = '🟢 Conectado ao Librali';
            connectionStatus.className = 'connection-status connected';
        }
        
    } else {
        console.log('📱 Documento não encontrado');
        
        if (statusDiv) {
            statusDiv.textContent = 'Status: Aguardando dados do jogo...';
            statusDiv.className = 'status waiting';
        }
        
        const connectionStatus = document.getElementById('connectionStatus');
        if (connectionStatus) {
            connectionStatus.textContent = '⚠️ Sem dados';
            connectionStatus.className = 'connection-status waiting';
        }
    }
}, (error) => {
    console.error('❌ Erro de conexão Firebase:', error);
    
    const statusDiv = document.getElementById('status');
    if (statusDiv) {
        statusDiv.textContent = 'Erro: Falha na conexão com Firebase';
        statusDiv.className = 'status error';
    }
    
    const connectionStatus = document.getElementById('connectionStatus');
    if (connectionStatus) {
        connectionStatus.textContent = '🔴 Erro de conexão';
        connectionStatus.className = 'connection-status error';
    }
});


console.log('🔥 Librali Firebase App iniciado');
console.log('📊 Monitorando: libraliGame/currentSession');