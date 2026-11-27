-- Execute este script conectado ao banco projeto_tarefas.
CREATE TABLE IF NOT EXISTS tarefas (
    id        INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    titulo    VARCHAR(100) NOT NULL,
    descricao TEXT,
    status    VARCHAR(20)  NOT NULL DEFAULT 'pendente'
              CHECK (status IN ('pendente', 'em_andamento', 'concluida')),
    criada_em TIMESTAMP    NOT NULL DEFAULT NOW()
);

