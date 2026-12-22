<?php
declare(strict_types=1);

/** Les rayons : catalogues et sélections se créent, se modifient et s'affichent de la même façon. */
abstract class CollectionController extends Controller
{
    /** @var class-string<Collection> */
    protected const MODEL = Collection::class;

    /** Textes et adresses propres à chaque sorte de rayon. */
    protected const TEXTS = [];

    public function index(): void
    {
        $this->render('collections', static::TEXTS['title'],
            ['texts' => static::TEXTS, 'collections' => static::MODEL::withRessources($this->pdo)]);
    }

    public function manage(): void
    {
        $this->requireRole(...self::STAFF);
        if ($this->submitted()) {
            static::MODEL::delete($this->pdo, (int) posted('id'));
            flash('success', static::TEXTS['deleted']);
            $this->redirect(static::TEXTS['manage']);
        }
        $this->render('collection_manage', static::TEXTS['manageTitle'],
            ['texts' => static::TEXTS, 'collections' => static::MODEL::all($this->pdo)]);
    }

    public function create(): void
    {
        $author = $this->requireRole(...self::STAFF);
        $values = ['nom' => '', 'description' => ''];
        $error = null;
        if ($this->submitted()) {
            [$values, $error] = $this->input();
            $error ??= $this->unlessTaken(function () use ($values, $author): void {
                $id = static::MODEL::create($this->pdo, $values['nom'], $values['description'], (int) $author['id']);
                $this->redirect(static::TEXTS['edit'] . "?id=$id");
            });
        }
        $this->render('collection_form', static::TEXTS['createTitle'], ['texts' => static::TEXTS] + compact('values', 'error'), $error ? 422 : 200);
    }

    public function edit(): void
    {
        $this->requireRole(...self::STAFF);
        $id = (int) query('id');
        $values = static::MODEL::find($this->pdo, $id) ?? throw new HttpError(404, 'Ce rayon n’existe pas.');
        $chosen = static::MODEL::ressourceIds($this->pdo, $id);
        $error = null;
        if ($this->submitted()) {
            [$values, $error] = $this->input();
            $chosen = posted_ids('ressources');
            $error ??= $this->unlessTaken(function () use ($id, $values, $chosen): void {
                static::MODEL::update($this->pdo, $id, $values['nom'], $values['description'], $chosen);
                flash('success', 'Modifications enregistrées.');
                $this->redirect(static::TEXTS['edit'] . "?id=$id");
            });
        }
        $this->render('collection_form', static::TEXTS['editTitle'],
            ['texts' => static::TEXTS, 'ressources' => Ressource::all($this->pdo)] + compact('id', 'values', 'chosen', 'error'), $error ? 422 : 200);
    }

    private function input(): array
    {
        $values = ['nom' => posted('nom'), 'description' => posted('description')];
        return [$values, $this->check($values, ['nom' => ['nom', 150], 'description' => ['description', 2000]])];
    }

    private function unlessTaken(callable $save): string
    {
        try {
            $save();
        } catch (PDOException $problem) {
            return Model::isDuplicate($problem) ? 'Ce nom est déjà pris.' : throw $problem;
        }
        return '';
    }
}
