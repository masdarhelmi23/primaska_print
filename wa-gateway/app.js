const { Client, LocalAuth } = require('whatsapp-web.js');
const express = require('express');
const QRCode = require('qrcode');
const cors = require('cors');

const app = express();

// --- REVISI PENTING: Middleware agar bisa membaca kiriman Laravel ---
app.use(cors()); 
app.use(express.json()); // Membaca data format JSON
app.use(express.urlencoded({ extended: true })); // Membaca data format Form dari Laravel

let lastQr = "";
let isReady = false;
let logs = []; // Penampung log untuk dikirim ke Laravel

// Fungsi pembantu untuk mencatat log
function addLog(msg) {
    const now = new Date();
    const time = now.getHours().toString().padStart(2, '0') + ":" + 
                 now.getMinutes().toString().padStart(2, '0') + ":" + 
                 now.getSeconds().toString().padStart(2, '0');
    
    const logEntry = `[${time}] ${msg}`;
    logs.push(logEntry);
    
    // Batasi log supaya tidak membebani memori (simpan 20 log terakhir saja)
    if (logs.length > 20) {
        logs.shift();
    }
    
    console.log(logEntry); // Tetap tampil di terminal Node.js
}

const client = new Client({
    authStrategy: new LocalAuth(),
    puppeteer: {
        handleSIGINT: false,
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    }
});

// Event ketika QR Code muncul untuk di-scan
client.on('qr', (qr) => {
    isReady = false;
    QRCode.toDataURL(qr, (err, url) => {
        lastQr = url;
    });
    addLog('QR Code baru dihasilkan! Silakan scan di Dashboard.');
});

// Event ketika WhatsApp sudah siap digunakan
client.on('ready', () => {
    isReady = true;
    lastQr = ""; 
    addLog('WhatsApp Gateway Primaska: SIAP DIGUNAKAN!');
});

// Event ketika koneksi terputus
client.on('disconnected', (reason) => {
    isReady = false;
    addLog('WhatsApp Terputus: ' + reason);
    client.initialize(); 
});

// Endpoint untuk dicek statusnya oleh Dashboard Laravel
app.get('/status-wa', (req, res) => {
    res.json({
        connected: isReady,
        qr: lastQr,
        message: isReady ? 'Terhubung' : (lastQr ? 'Scan QR' : 'Menghubungkan...'),
        logs: logs // Mengirim array log ke Dashboard Laravel
    });
});

// Endpoint untuk menerima perintah kirim pesan dari Laravel
app.post('/send-message', async (req, res) => {
    const { target, message } = req.body;
    
    if (!isReady) {
        addLog(`Gagal kirim ke ${target}: WhatsApp belum siap.`);
        return res.status(500).json({ status: false, message: 'WhatsApp belum siap!' });
    }

    try {
        const number = target.includes('@c.us') ? target : `${target}@c.us`;
        await client.sendMessage(number, message);
        
        addLog(`Pesan TERKIRIM ke: ${target}`);
        res.json({ status: true });
    } catch (error) {
        addLog(`GAGAL kirim ke ${target}: ${error.message}`);
        res.status(500).json({ status: false, error: error.message });
    }
});

const PORT = 3000;
app.listen(PORT, () => {
    addLog(`Node.js Gateway jalan di http://localhost:${PORT}`);
});

addLog('Memulai koneksi WhatsApp...');
client.initialize();