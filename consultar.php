<?php include 'includes/conexao.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tabela</title>
    <style>
        table{
            width: 100y;
            border-collapse:collapse;
        }
        table,th,td{
            border: 1px solid rgb(235, 236, 241);
        }
        th,td{
            padding: 8px;
            text-align:left;
        }
        th{
            background-color: rgb(77, 213, 236)
        }
    </style>
</head>
<body>
<?php  include "includes/menu.php" ?>  
    <Table>
        <thead>
            <tr>
                <th> ID </th>
                <th> Nome </th>
                <th> Email </th>
                <th> Cep </th>
                <th> Opções </th>
            </tr>
        </thead>   
        <tbody>
            <?php
                $sql = "SELECT * FROM cb_raissa.pessoa";
                $result = mysqli_query($conn, $sql);

                if(mysqli_num_rows($result) > 0){
                    while ($row = mysqli__fetch_assoc($result)) {
                        echo "<tr>";
                            $id= $row['idpessoa'];
                            echo "<td>" . $row['idpessoa'] . "</td>";
                            echo "<td>" . $row['nome'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $row['cep'] . "</td>";
                            echo "<td>
                                </td>";
                        echo "</tr>";      
                    }
                } else {
                    echo "<tr><td colspan='5'>Nenhum registro encontrado.</td></tr>"; 
                }
            ?>
        </tbody>
    </table>
</body>
</html>