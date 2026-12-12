<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Developer;
use Throwable;

final class DeveloperController
{
    private function data(): array
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'website' => trim($_POST['website'] ?? ''),
        ];
    }

    private function validate(array $data): void
    {
        if ($data['name'] === '') {
            throw new \RuntimeException('Укажите название разработчика.');
        }
        if ($data['website'] !== '' && !filter_var($data['website'], FILTER_VALIDATE_URL)) {
            throw new \RuntimeException('Укажите корректный URL сайта.');
        }
    }

    public function index(): void
    {
        render_view('developers/index', ['developers' => (new Developer())->all()]);
    }

    public function show(string $id): void
    {
        $model = new Developer();
        $developer = $model->find((int) $id);
        if (!$developer) {
            http_response_code(404);
            exit('Разработчик не найден');
        }
        render_view('developers/show', ['developer' => $developer, 'games' => $model->games((int) $id)]);
    }

    public function create(): void
    {
        render_view('developers/form', ['developer' => null, 'formAction' => '/developers']);
    }

    public function store(): void
    {
        require_csrf();
        try {
            $data = $this->data();
            $this->validate($data);
            $id = (new Developer())->create($data);
            set_flash('success', 'Разработчик добавлен.');
            redirect('/developers/' . $id);
        } catch (Throwable $exception) {
            set_flash('error', $exception->getMessage());
            redirect('/developers/create');
        }
    }

    public function edit(string $id): void
    {
        $developer = (new Developer())->find((int) $id);
        if (!$developer) {
            http_response_code(404);
            exit('Разработчик не найден');
        }
        render_view('developers/form', ['developer' => $developer, 'formAction' => '/developers/' . $id . '/update']);
    }

    public function update(string $id): void
    {
        require_csrf();
        try {
            $data = $this->data();
            $this->validate($data);
            (new Developer())->update((int) $id, $data);
            set_flash('success', 'Данные разработчика обновлены.');
            redirect('/developers/' . $id);
        } catch (Throwable $exception) {
            set_flash('error', $exception->getMessage());
            redirect('/developers/' . $id . '/edit');
        }
    }

    public function delete(string $id): void
    {
        require_csrf();
        try {
            (new Developer())->delete((int) $id);
            set_flash('success', 'Разработчик удалён.');
        } catch (Throwable $exception) {
            set_flash('error', 'Нельзя удалить разработчика, пока с ним связаны игры.');
        }
        redirect('/developers');
    }
}
