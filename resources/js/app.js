import './bootstrap';
import mqtt from 'mqtt';

const host = import.meta.env.VITE_MQTT_HOST;
const port = import.meta.env.VITE_MQTT_PORT;
const username = import.meta.env.VITE_MQTT_USERNAME;
const password = import.meta.env.VITE_MQTT_PASSWORD;

const client = mqtt.connect(`ws://${host}:${port}/mqtt`, {
    username: username,
    password: password,
    clientId: 'FanshubWeb_' + Math.random().toString(16).slice(2, 10),
    clean: true,
    connectTimeout: 5000,
    reconnectPeriod: 3000,
});

client.on('connect', () => {
    console.log('Website berhasil terhubung ke MQTT!');

    client.subscribe('fanshub/suhu', (err) => {
        if (err) {
            console.error('Gagal subscribe:', err);
        } else {
            console.log('Berhasil membaca topik fanshub/suhu');
        }
    });
});

client.on('message', (topic, message) => {
    const data = JSON.parse(message.toString());

    console.log('Data MQTT diterima:', data);

    window.dispatchEvent(
        new CustomEvent('mqtt-temperature', {
            detail: data
        })
    );
});

client.on('error', (error) => {
    console.error('MQTT Error:', error);
});