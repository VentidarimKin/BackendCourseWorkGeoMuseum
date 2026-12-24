<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\AuthenticateAdmin;
use Museum\Application\DeleteExhibit;
use Museum\Application\DeleteExhibitPhoto;
use Museum\Application\GetExhibit;
use Museum\Application\ListExhibits;
use Museum\Application\SaveExhibit;
use Museum\Application\UploadedFile;
use Museum\Application\UploadRejected;
use Museum\Domain\ExhibitData;
use Museum\Presentation\AdminSession;
use Museum\Presentation\View;

/** Раздел администратора: вход и выход, список экспонатов, добавление, изменение и удаление. */
final class AdminController
{
    /** Наибольший номер, который помещается в столбец integer. */
    private const MAX_ID = 2147483647;

    public function __construct(
        private readonly AuthenticateAdmin $authenticate,
        private readonly ListExhibits $listExhibits,
        private readonly GetExhibit $getExhibit,
        private readonly SaveExhibit $saveExhibit,
        private readonly DeleteExhibit $deleteExhibit,
        private readonly DeleteExhibitPhoto $deleteExhibitPhoto,
        private readonly AdminSession $session,
        private readonly View $view,
    ) {
    }

    /** @param array<string, string> $params */
    public function loginForm(array $params = []): string
    {
        if ($this->session->isAuthenticated()) {
            return $this->redirect('/admin/exhibits');
        }

        return $this->renderLogin(null);
    }

    /** @param array<string, string> $params */
    public function login(array $params = []): string
    {
        if (!$this->session->checkCsrf($this->post('csrf'))) {
            return $this->forbidden();
        }
        $admin = $this->authenticate->execute($this->post('login') ?? '', $this->post('password') ?? '');
        if ($admin === null) {
            http_response_code(401);
            return $this->renderLogin('Неверный логин или пароль.');
        }
        $this->session->signIn($admin);

        return $this->redirect('/admin/exhibits');
    }

    /** @param array<string, string> $params */
    public function logout(array $params = []): string
    {
        if (!$this->session->checkCsrf($this->post('csrf'))) {
            return $this->forbidden();
        }
        $this->session->signOut();

        return $this->redirect('/');
    }

    /** @param array<string, string> $params */
    public function index(array $params = []): string
    {
        if (!$this->session->isAuthenticated()) {
            return $this->redirect('/admin/login');
        }

        return $this->view->render('admin/exhibits', [
            'exhibits' => $this->listExhibits->execute(),
            'csrf' => $this->session->csrfToken(),
            'flash' => $this->session->pullFlash(),
            'adminLogin' => $this->session->login(),
        ], 'Управление экспонатами');
    }

    /** @param array<string, string> $params */
    public function form(array $params = []): string
    {
        if (!$this->session->isAuthenticated()) {
            return $this->redirect('/admin/login');
        }
        $exhibit = null;
        if (isset($params['id'])) {
            $exhibit = $this->findExhibit($params['id']);
            if ($exhibit === null) {
                return $this->notFound();
            }
        }

        return $this->renderForm($exhibit, $this->valuesOf($exhibit), []);
    }

    /** @param array<string, string> $params */
    public function save(array $params = []): string
    {
        if (!$this->session->isAuthenticated()) {
            return $this->redirect('/admin/login');
        }
        $exhibit = null;
        if (isset($params['id'])) {
            $exhibit = $this->findExhibit($params['id']);
            if ($exhibit === null) {
                return $this->notFound();
            }
        }
        // Если отправлено больше, чем разрешает post_max_size, PHP отбрасывает всю форму целиком
        if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            http_response_code(413);
            return $this->renderForm($exhibit, $this->valuesOf($exhibit), ['Отправленные файлы слишком большие. Общий размер формы не должен превышать 55 МБ.']);
        }
        if (!$this->session->checkCsrf($this->post('csrf'))) {
            return $this->forbidden();
        }

        $values = [
            'title' => trim($this->post('title') ?? ''),
            'type' => $this->post('type') ?? '',
            'description' => trim($this->post('description') ?? ''),
            'age_period' => trim($this->post('age_period') ?? ''),
            'find_place' => trim($this->post('find_place') ?? ''),
            'hall' => trim($this->post('hall') ?? ''),
            'model_credit' => trim($this->post('model_credit') ?? ''),
            'photo_credit' => trim($this->post('photo_credit') ?? ''),
            'is_featured' => $this->post('is_featured') !== null,
        ];
        $data = new ExhibitData(
            $values['title'], $values['type'], $values['description'],
            $this->nullIfEmpty($values['age_period']), $this->nullIfEmpty($values['find_place']),
            $this->nullIfEmpty($values['hall']), null, null, $this->nullIfEmpty($values['model_credit']),
            $values['is_featured']
        );
        $errors = $data->errors();
        if (mb_strlen($values['photo_credit']) > 300) {
            $errors[] = 'Поле «Автор и источник новых фотографий» не должно быть длиннее 300 символов.';
        }
        if ($errors !== []) {
            http_response_code(422);
            return $this->renderForm($exhibit, $values, $errors);
        }

        try {
            $id = $this->saveExhibit->execute(
                $exhibit?->id,
                $data,
                $this->uploadedModel(),
                $this->uploadedPhotos(),
                $this->nullIfEmpty($values['photo_credit'])
            );
        } catch (UploadRejected $rejected) {
            http_response_code(422);
            return $this->renderForm($exhibit, $values, [$rejected->getMessage()]);
        }
        $this->session->flash($exhibit === null ? 'Экспонат добавлен.' : 'Изменения сохранены.');

        return $this->redirect('/admin/exhibits');
    }

    /** @param array<string, string> $params */
    public function delete(array $params = []): string
    {
        if (!$this->session->isAuthenticated()) {
            return $this->redirect('/admin/login');
        }
        if (!$this->session->checkCsrf($this->post('csrf'))) {
            return $this->forbidden();
        }
        $id = $this->idFrom($params['id'] ?? '');
        if ($id === null || !$this->deleteExhibit->execute($id)) {
            return $this->notFound();
        }
        $this->session->flash('Экспонат удалён.');

        return $this->redirect('/admin/exhibits');
    }

    /** @param array<string, string> $params */
    public function deletePhoto(array $params = []): string
    {
        if (!$this->session->isAuthenticated()) {
            return $this->redirect('/admin/login');
        }
        if (!$this->session->checkCsrf($this->post('csrf'))) {
            return $this->forbidden();
        }
        $exhibitId = $this->idFrom($params['id'] ?? '');
        $photoId = $this->idFrom($params['photo_id'] ?? '');
        if ($exhibitId === null || $photoId === null) {
            return $this->notFound();
        }
        $status = $this->deleteExhibitPhoto->execute($exhibitId, $photoId);
        if ($status === DeleteExhibitPhoto::STATUS_NOT_FOUND) {
            return $this->notFound();
        }
        if ($status === DeleteExhibitPhoto::STATUS_FILE_ERROR) {
            $this->session->flash('Запись фотографии удалена из базы, но файл не удалось удалить с диска.');
        } else {
            $this->session->flash('Фотография удалена.');
        }

        return $this->redirect('/admin/exhibits/' . $exhibitId . '/edit');
    }

    private function findExhibit(string $rawId): ?\Museum\Domain\Exhibit
    {
        $id = $this->idFrom($rawId);

        return $id === null ? null : $this->getExhibit->execute($id);
    }

    private function idFrom(string $raw): ?int
    {
        $id = (int) $raw;

        return ($id >= 1 && $id <= self::MAX_ID) ? $id : null;
    }

    /** Значение текстового поля формы или null, если поля нет или оно не строка. */
    private function post(string $name): ?string
    {
        $value = $_POST[$name] ?? null;

        return is_string($value) ? $value : null;
    }

    private function nullIfEmpty(string $value): ?string
    {
        return $value === '' ? null : $value;
    }

    /** Файл модели из формы; null, если файл не выбран. */
    private function uploadedModel(): ?UploadedFile
    {
        $f = $_FILES['model'] ?? null;
        if (!is_array($f) || !is_string($f['name'] ?? null) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return new UploadedFile($f['name'], (string) $f['tmp_name'], (int) $f['size'], (int) $f['error']);
    }

    /** @return list<UploadedFile> выбранные фотографии (поле формы допускает несколько файлов) */
    private function uploadedPhotos(): array
    {
        $f = $_FILES['photos'] ?? null;
        if (!is_array($f) || !is_array($f['name'] ?? null)) {
            return [];
        }
        $files = [];
        foreach ($f['name'] as $i => $name) {
            $error = (int) ($f['error'][$i] ?? UPLOAD_ERR_NO_FILE);
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $files[] = new UploadedFile((string) $name, (string) ($f['tmp_name'][$i] ?? ''), (int) ($f['size'][$i] ?? 0), $error);
        }

        return $files;
    }

    /**
     * Начальные значения полей формы: пустые для нового экспоната, из базы для изменяемого.
     *
     * @return array<string, mixed>
     */
    private function valuesOf(?\Museum\Domain\Exhibit $e): array
    {
        return [
            'title' => $e?->title ?? '',
            'type' => $e?->type ?? 'mineral',
            'description' => $e?->description ?? '',
            'age_period' => $e?->agePeriod ?? '',
            'find_place' => $e?->findPlace ?? '',
            'hall' => $e?->hall ?? '',
            'model_credit' => $e?->modelCredit ?? '',
            'photo_credit' => '',
            'is_featured' => $e?->isFeatured ?? false,
        ];
    }

    /**
     * @param array<string, mixed> $values
     * @param list<string> $errors
     */
    private function renderForm(?\Museum\Domain\Exhibit $exhibit, array $values, array $errors): string
    {
        return $this->view->render('admin/exhibit_form', [
            'exhibit' => $exhibit,
            'values' => $values,
            'errors' => $errors,
            'csrf' => $this->session->csrfToken(),
            'flash' => $this->session->pullFlash(),
        ], $exhibit === null ? 'Новый экспонат' : 'Изменение экспоната');
    }

    private function renderLogin(?string $error): string
    {
        return $this->view->render('admin/login', ['error' => $error, 'csrf' => $this->session->csrfToken()], 'Вход для сотрудников');
    }

    private function redirect(string $url): string
    {
        http_response_code(303);
        header('Location: ' . $url);

        return '';
    }

    private function forbidden(): string
    {
        http_response_code(403);

        return $this->view->render('errors/403', [], 'Запрос отклонён');
    }

    private function notFound(): string
    {
        http_response_code(404);

        return $this->view->render('errors/404', [], 'Страница не найдена');
    }
}
