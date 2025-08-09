<?php

namespace Controller;

use Model\User;

class UserController
{
    public function getUsers()
    {
        $user = new User();
        $users = $user->getUsers();

        if ($users) {
            // Envia a resposta JSON
            header("Content-Type: application/json", true, 200);
            echo json_encode($users);
        } else {
            header("Content-Type: application/json", true, 404);
            echo json_encode(["message" => "Usuários não encontrados"]);
        }
    }

    // Função para criar um usuário
    public function createUser()
    {
        // Obtém os dados da requisição
        $data = json_decode(file_get_contents("php://input"));

        if (isset($data->name) && isset($data->email)) {
            $user = new User();
            $user->name = $data->name;
            $user->email = $data->email;

            if ($user->createUser()) {
                header("Content-Type: application/json", true, 201);
                echo json_encode(["message" => "Usuário criado com sucesso"]);
            } else {
                header("Content-Type: application/json", true, 500);
                echo json_encode(["message" => "Falha ao criar usuário"]);
            }
        } else {
            header("Content-Type: application/json", true, 400);
            echo json_encode(["message" => "Informação inválida"]);
        }
    }

    // Função para editar um usuário
    public function updateUser() {
        // Obtém os dados da requisição
        $data = json_decode(file_get_contents("php://input"));
            header("Content-Type: application/json", true, 200);

        if (isset($data->id) && isset($data->name) && isset($data->email)) {
            $user = new User();
            $user->id = $data->id;
            $user->name = $data->name;
            $user->email = $data->email;

            if ($user->updateUser()) {
                header("Content-Type: application/json", true, 200);
                echo json_encode(["message" => "Usuário atualizado com sucesso"]);
            } else {
                header("Content-Type: application/json", true, 500);
                echo json_encode(["message" => "Falha ao atualizar usuário"]);
            }
        } else {
            header("Content-Type: application/json", true, 400);
            echo json_encode(["message" => "Informação inválida"]);
        }
    }

    // Função para deletar um usuário
    public function deleteUser()
    {
        // Obtém os dados da requisição
        $id = $_GET['id'] ?? null; // Verifica se o ID foi passado na URL

        if ($id) {
            $user = new User();
            $user->id = $id;

            if ($user->deleteUser()) {
                header("Content-Type: application/json", true, 200);
                echo json_encode(["message" => "Usuário excluído com sucesso"]);
            } else {
                header("Content-Type: application/json", true, 500);
                echo json_encode(["message" => "Falha ao excluir usuário"]);
            }
        } else {
            header("Content-Type: application/json", true, 400);
            echo json_encode(["message" => "ID inválido"]);
        }
    }
}

?>