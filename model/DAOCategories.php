<?php
include_once 'config.php';
include_once 'Categories.php';

class DAOCategories
{
    private $pdo;

    private function conectar()
    {
        $dsn = "mysql:host=" . SERVER . ";dbname=" . BD . ";charset=utfmb4";
        try {
            $this->pdo = new PDO($dsn, USUARIO, PWD);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Conexión fallida: " . $e->getMessage());
        }
    }

    public function desconectar()
    {
        $this->pdo = null;
    }

    public function getTabla()
    {
        $this->conectar();
        $stmt = $this->pdo->query('SELECT * FROM Category');
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $html = "<table class='table table-striped'>";

        $html .= "<thead><tr>
                <th>CategoryId</th>
                <th>CategoryName</th>
                <th>Description</th>
                </tr></thead><tbody>";

        foreach ($categories as $cat) {
            $html .= "<th>";
            $html .= "<td>" . htmlspecialchars($cat['categoryId']) . "</td>";
            $html .= "<td>" . htmlspecialchars($cat['categoryName']) . "</td>";
            $html .= "<td>" . htmlspecialchars($cat['description']) . "</td>";
        }

        $html .= "</tbody></table>";
        return $html;
    }
}
