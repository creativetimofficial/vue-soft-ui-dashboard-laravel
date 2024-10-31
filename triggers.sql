DELIMITER //

CREATE TRIGGER after_rastreabilidades_update
AFTER UPDATE ON rastreabilidades
FOR EACH ROW
BEGIN
    DECLARE user_id BIGINT(20);

    -- Defina o ID do usuário que fez a modificação
    SET user_id = NEW.responsavel_modificacao;

    IF (NEW.op <> OLD.op) OR (OLD.op = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'ordem de produção', OLD.data_geracao, NEW.data_geracao, user_id, NOW());
    END IF;

    IF (NEW.pv <> OLD.pv) OR (OLD.pv = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'pv', OLD.pv, NEW.pv, user_id, NOW());
    END IF;

    IF (NEW.codigo_net <> OLD.codigo_net) OR (OLD.codigo_net = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Código NET', OLD.codigo_net, NEW.codigo_net, user_id, NOW());
    END IF;

    IF (NEW.ref_sistema <> OLD.ref_sistema) OR (OLD.ref_sistema = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Referência do sistema', OLD.ref_sistema, NEW.ref_sistema, user_id, NOW());
    END IF;

    IF (NEW.obra_alocada <> OLD.obra_alocada) OR (OLD.obra_alocada = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Obra alocada', OLD.obra_alocada, NEW.obra_alocada, user_id, NOW());
    END IF;

    IF (NEW.n_fatura <> OLD.n_fatura) OR (OLD.n_fatura = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Número da fatura', OLD.n_fatura, NEW.n_fatura, user_id, NOW());
    END IF;

    IF (NEW.data_enviado <> OLD.data_enviado) OR (OLD.data_enviado = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Data de envio', OLD.data_enviado, NEW.data_enviado, user_id, NOW());
    END IF;

    IF (NEW.garantia_dias <> OLD.garantia_dias) OR (OLD.garantia_dias = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Prazo de garantia', OLD.garantia_dias, NEW.garantia_dias, user_id, NOW());
    END IF;

    IF (NEW.condicao_garantia <> OLD.condicao_garantia) OR (OLD.condicao_garantia = NULL) THEN
        INSERT INTO rastreabilidades_logs (rastreabilidade_id, campo, valor_anterior, valor_novo, modificado_por, modificado_em)
        VALUES (NEW.id, 'Condições de garantia', OLD.condicao_garantia, NEW.condicao_garantia, user_id, NOW());
    END IF;

    -- Continue com outros campos que você deseja rastrear...
    
END;
//
DELIMITER ;
