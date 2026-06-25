<?php
/**
 * Classe responsável pela conexão com o banco de dados usando PDO.
 * Ajuste as constantes abaixo conforme sua configuração do XAMPP/Laragon.
 */
class Database
{
    private const HOST = '127.0.0.1';
    private const DB_NAME = 'cadastro_estudos';
    private const USER = 'root';
    private const PASS = ''; // No XAMPP/Laragon, normalmente é vazio. Ajuste se necessário.
    private const CHARSET = 'utf8mb4';

    private static ?PDO $conexao = null;

    /**
     * Retorna uma instância única (singleton) da conexão PDO.
     */
    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $dsn = "mysql:host=" . self::HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::CHARSET;

            $opcoes = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conexao = new PDO($dsn, self::USER, self::PASS, $opcoes);
            } catch (PDOException $e) {
                die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
            }
        }

        return self::$conexao;
    }
}
