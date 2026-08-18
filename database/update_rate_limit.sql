USE fila_inteligente;

CREATE TABLE IF NOT EXISTS tentativas_acesso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(150) NOT NULL,
    tentativas INT NOT NULL DEFAULT 1,
    primeira_tentativa TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_tentativa TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    bloqueado_ate DATETIME NULL,
    UNIQUE KEY uq_tentativas_chave (chave)
);
