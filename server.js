import { spawn } from 'child_process';

console.log('Starting PHP server on port 5000...');

const phpServer = spawn('php', ['-S', '0.0.0.0:5000'], {
  stdio: 'inherit',
  shell: true
});

phpServer.on('error', (error) => {
  console.error('Failed to start PHP server:', error);
  process.exit(1);
});

phpServer.on('exit', (code) => {
  console.log(`PHP server exited with code ${code}`);
  process.exit(code);
});

process.on('SIGTERM', () => {
  console.log('Received SIGTERM, stopping PHP server...');
  phpServer.kill('SIGTERM');
});

process.on('SIGINT', () => {
  console.log('Received SIGINT, stopping PHP server...');
  phpServer.kill('SIGINT');
});
