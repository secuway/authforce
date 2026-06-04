require('dotenv').config();
const axios = require('axios');

const interval = 5000; // 1 second

const { BITDEFENDER_API_KEY, BITDEFENDER_API_URL } = process.env;

const pushPayload = {
    jsonrpc: '2.0',
    id: Date.now().toString(),
    method: 'setPushEventSettings',
    params: {
        events: ['av','network-monitor'],
        enabled: true,
    }
};

const startPushStream = async () => {

    console.log(pushPayload);

    try {
        const response = await axios.post(
            `${BITDEFENDER_API_URL}push`,
            pushPayload,
            {
                responseType: 'stream',
                headers: {
                    'Authorization': `Basic ${Buffer.from(BITDEFENDER_API_KEY + ':').toString('base64')}`,
                    'Content-Type': 'application/json'
                },
                timeout: 0
            }
        );

        let buffer = '';
        response.data.on('data', (chunk) => {

            buffer += chunk.toString();
            let lines = buffer.split('\n');
            buffer = lines.pop();

            console.log(lines);

            for (const line of lines) {
                if (!line.trim()) continue;
                let msg;
                try {
                    msg = JSON.parse(line);

                } catch (e) {
                    console.error('Error parsing JSON:', e.message, 'Line:', line);
                    continue;
                }

                console.log('Received message', msg);
            }

        });

        response.data.on('end', () => {
            console.log('Stream ended');
            setTimeout(startPushStream, interval);
        });

        response.data.on('error', (error) => {
            console.error('Stream error:', error.message);
            setTimeout(startPushStream, interval);
        })

    } catch (error) {
        console.error('Connection error:', error.message);
        console.log('Retrying in 5s…');
        setTimeout(startPushStream, interval);
    }
}

const handleEvent = async (event) => {
    console.log('Received event:', event);
    // Here you can add logic to handle the event, e.g., send a notification or log it
}

startPushStream();
