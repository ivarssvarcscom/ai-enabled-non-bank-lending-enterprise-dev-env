import http from 'node:http';
http.createServer((req,res)=>{res.setHeader('Content-Type','text/html');res.end('<h1>Generic frontend sandbox</h1><a href="http://localhost:8080/health">Backend health</a>');}).listen(5173,'0.0.0.0');
