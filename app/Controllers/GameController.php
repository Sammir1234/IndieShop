<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Developer;
use App\Models\Game;
use Throwable;

final class GameController
{
    private function upload(array $file, string $kind, ?string $old = null): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $old;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Ошибка при загрузке файла.');
        }

        $allowed = $kind === 'game'
            ? ['zip' => 'application/zip', '7z' => 'application/x-7z-compressed', 'rar' => 'application/vnd.rar']
            : ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

        $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        if (!array_key_exists($extension, $allowed)) {
            throw new \RuntimeException($kind === 'game'
                ? 'Игровой файл должен иметь формат ZIP, 7Z или RAR.'
                : 'Обложка должна иметь формат JPG, PNG или WEBP.');
        }

        if ($kind === 'cover') {
            $imageInfo = @getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                throw new \RuntimeException('Загруженный файл не является изображением.');
            }
        }

        $directory = BASE_PATH . '/storage/' . ($kind === 'game' ? 'games' : 'covers');
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Не удалось создать каталог для файлов.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            throw new \RuntimeException('Не удалось сохранить загруженный файл.');
        }

        if ($old !== null) {
            $oldPath = $directory . '/' . basename($old);
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        return $filename;
    }

    private function formData(): array
    {
        return [
            'developer_id' => (int) ($_POST['developer_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'genre' => trim($_POST['genre'] ?? ''),
            'platform' => trim($_POST['platform'] ?? ''),
            'version' => trim($_POST['version'] ?? ''),
            'requirements' => trim($_POST['requirements'] ?? ''),
        ];
    }

    private function validate(array $data): void
    {
        if ($data['developer_id'] < 1 || $data['title'] === '' || $data['description'] === '') {
            throw new \RuntimeException('Заполните название, описание и выберите разработчика.');
        }
        if (mb_strlen($data['title']) > 150) {
            throw new \RuntimeException('Название игры не должно превышать 150 символов.');
        }
        if (!(new Developer())->find($data['developer_id'])) {
            throw new \RuntimeException('Выбранный разработчик не найден.');
        }
    }

    public function index(): void
    {
        render_view('games/index', ['games' => (new Game())->all()]);
    }

    public function show(string $id): void
    {
        $game = (new Game())->find((int) $id);
        if (!$game) {
            http_response_code(404);
            exit('Игра не найдена');
        }
        render_view('games/show', ['game' => $game]);
    }

    public function create(): void
    {
        render_view('games/form', ['game' => null, 'developers' => (new Developer())->all(), 'formAction' => '/games']);
    }

    public function store(): void
    {
        require_csrf();
        $gameFile = null;
        $coverFile = null;
        try {
            $data = $this->formData();
            $this->validate($data);
            $gameFile = $this->upload($_FILES['game_file'] ?? [], 'game');
            if (!$gameFile) {
                throw new \RuntimeException('Необходимо загрузить архив игры.');
            }
            $coverFile = $this->upload($_FILES['cover_file'] ?? [], 'cover');
            $data['game_file'] = $gameFile;
            $data['cover_file'] = $coverFile;
            $id = (new Game())->create($data);
            set_flash('success', 'Игра успешно добавлена.');
            redirect('/games/' . $id);
        } catch (Throwable $exception) {
            foreach ([['games', $gameFile], ['covers', $coverFile]] as [$folder, $filename]) {
                if ($filename && is_file(BASE_PATH . '/storage/' . $folder . '/' . $filename)) {
                    unlink(BASE_PATH . '/storage/' . $folder . '/' . $filename);
                }
            }
            set_flash('error', $exception->getMessage());
            redirect('/games/create');
        }
    }

    public function edit(string $id): void
    {
        $game = (new Game())->find((int) $id);
        if (!$game) {
            http_response_code(404);
            exit('Игра не найдена');
        }
        render_view('games/form', ['game' => $game, 'developers' => (new Developer())->all(), 'formAction' => '/games/' . $id . '/update']);
    }

    public function update(string $id): void
    {
        require_csrf();
        $model = new Game();
        $old = $model->find((int) $id);
        if (!$old) {
            http_response_code(404);
            exit('Игра не найдена');
        }

        $newGameFile = null;
        $newCoverFile = null;
        try {
            $data = $this->formData();
            $this->validate($data);
            $newGameFile = $this->upload($_FILES['game_file'] ?? [], 'game', $old['game_file']);
            $newCoverFile = $this->upload($_FILES['cover_file'] ?? [], 'cover', $old['cover_file']);
            $data['game_file'] = $newGameFile;
            $data['cover_file'] = $newCoverFile;
            $model->update((int) $id, $data);
            set_flash('success', 'Информация об игре обновлена.');
            redirect('/games/' . $id);
        } catch (Throwable $exception) {
            set_flash('error', $exception->getMessage());
            redirect('/games/' . $id . '/edit');
        }
    }

    public function delete(string $id): void
    {
        require_csrf();
        $model = new Game();
        $game = $model->find((int) $id);
        if ($game) {
            $model->delete((int) $id);
            foreach (['games' => $game['game_file'], 'covers' => $game['cover_file']] as $folder => $filename) {
                if ($filename && is_file(BASE_PATH . '/storage/' . $folder . '/' . basename($filename))) {
                    unlink(BASE_PATH . '/storage/' . $folder . '/' . basename($filename));
                }
            }
            set_flash('success', 'Игра удалена.');
        }
        redirect('/games');
    }

    public function download(string $id): void
    {
        $game = (new Game())->find((int) $id);
        if (!$game || !$game['game_file']) {
            http_response_code(404);
            exit('Файл не найден');
        }
        $filename = basename($game['game_file']);
        $path = BASE_PATH . '/storage/games/' . $filename;
        if (!is_file($path)) {
            http_response_code(404);
            exit('Файл отсутствует на сервере');
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="game-' . (int) $id . '-' . $filename . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}
