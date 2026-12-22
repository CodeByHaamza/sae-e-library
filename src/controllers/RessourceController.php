<?php
declare(strict_types=1);

final class RessourceController extends Controller
{
    private const FILTERS = ['q', 'type', 'genre', 'theme', 'annee_min', 'annee_max', 'note_min', 'sort'];

    /** Nom affiché et longueur maximale ; une longueur négative rend le champ facultatif. */
    private const LIMITS = [
        'titre' => ['titre', 255], 'genre' => ['genre', 100], 'themes' => ['thèmes', -255], 'paysIntrigue' => ['pays', -100],
        'langues' => ['langues', -100], 'sousTitres' => ['sous-titres', -100], 'image_url' => ['adresse de l’image', -255],
    ];
    private const BOOK_LIMITS = ['auteur' => ['auteur', 150], 'editeur' => ['éditeur', -150], 'isbn' => ['ISBN', -20]];
    private const FILM_LIMITS = ['synopsis' => ['synopsis', -5000], 'castingEtInfoTechnique' => ['casting', -5000]];
    private const NUMBERS = [
        'anneeProduction' => ['L’année', -3000, 2100], 'nbrPage' => ['Le nombre de pages', 1, 100000], 'duree' => ['La durée', 1, 10000],
    ];

    // --- Pages publiques ---

    public function home(): void
    {
        $this->render('home', 'Accueil', [
            'popular' => Ressource::popular($this->pdo),
            'latest' => Ressource::latest($this->pdo, 4),
            'selections' => array_slice(Selection::all($this->pdo), 0, 3),
        ]);
    }

    public function index(): void
    {
        $filters = array_combine(self::FILTERS, array_map('query', self::FILTERS));
        $data = ['filters' => $filters, 'ressources' => Ressource::filter($this->pdo, $filters)];
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
            self::view('includes/results', $data);
            return;
        }
        $this->render('ressources', 'Toutes les œuvres', $data);
    }

    public function search(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $text = query('q');
        echo json_encode($text === '' ? [] : Ressource::search($this->pdo, $text), JSON_THROW_ON_ERROR);
    }

    public function top(): void
    {
        $this->render('grid', 'Les mieux notées', ['intro' => 'Les dix œuvres préférées des lecteurs.',
            'ressources' => Ressource::top($this->pdo), 'ranked' => true]);
    }

    public function latest(): void
    {
        $this->render('grid', 'Nouveautés', ['intro' => 'Les dernières œuvres arrivées à la médiathèque.',
            'ressources' => Ressource::latest($this->pdo), 'dated' => true]);
    }

    public function tag(): void
    {
        $tag = query('name');
        if ($tag === '') {
            throw new HttpError(404, 'Aucune étiquette demandée.');
        }
        $ressources = Ressource::withTag($this->pdo, $tag);
        $this->render('grid', $tag, ['intro' => plural(count($ressources), 'œuvre') . ' avec cette étiquette.', 'ressources' => $ressources]);
    }

    public function show(): void
    {
        $ressource = $this->requested();
        $id = (int) $ressource['id'];
        $error = null;
        if ($this->submitted()) {
            $error = $this->review($id);
        }
        $sort = query('sort');
        $reviews = Commentaire::forRessource($this->pdo, $id, $sort);
        $mine = null;
        foreach ($reviews as $review) {
            if ($review['id_utilisateur'] === ($this->user['id'] ?? null)) {
                $mine = $review;
            }
        }
        $votes = Ressource::votes($this->pdo, $id);
        $this->render('details', $ressource['titre'],
            compact('ressource', 'reviews', 'mine', 'votes', 'sort', 'error') + Ressource::neighbours($this->pdo, $id), $error ? 422 : 200);
    }

    // --- Espace de l'équipe ---

    public function manage(): void
    {
        $this->requireRole(...self::STAFF);
        $this->render('gestion', 'Gérer les œuvres', ['ressources' => Ressource::all($this->pdo)]);
    }

    public function create(): void
    {
        $this->requireRole(...self::STAFF);
        $this->form(null, ['typeRessource' => 'Livre'], []);
    }

    public function edit(): void
    {
        $this->requireRole(...self::STAFF);
        $ressource = $this->requested();
        $this->form((int) $ressource['id'], $ressource, Ressource::catalogueIds($this->pdo, (int) $ressource['id']));
    }

    public function delete(): void
    {
        $this->requireRole(...self::STAFF);
        $this->requirePost();
        if (!Ressource::delete($this->pdo, (int) posted('id'))) {
            throw new HttpError(404, 'Cette œuvre n’existe plus.');
        }
        flash('success', 'Œuvre supprimée.');
        $this->redirect('gestion.php');
    }

    // --- Détails ---

    private function requested(): array
    {
        return Ressource::find($this->pdo, (int) query('id')) ?? throw new HttpError(404, 'Cette œuvre n’est pas dans la médiathèque.');
    }

    /** Traite l'avis envoyé. Rend ce qui ne va pas, ou recharge la page. */
    private function review(int $id): string
    {
        $user = $this->requireLogin();
        if (posted('action') === 'delete') {
            // L'administration peut retirer l'avis de quelqu'un d'autre.
            $author = $user['role'] === 'Administrateur' && posted('auteur') !== '' ? (int) posted('auteur') : (int) $user['id'];
            Commentaire::delete($this->pdo, $id, $author);
            flash('success', 'Avis supprimé.');
            $this->redirect("details.php?id=$id");
        }
        if ($user['est_mute']) {
            return 'Tu ne peux plus publier d’avis pour le moment.';
        }
        $note = (int) posted('note');
        $text = posted('commentaire');
        if ($note < 1 || $note > 5) {
            return 'Choisis une note de 1 à 5.';
        }
        $error = $this->check(['commentaire' => $text], ['commentaire' => ['commentaire', 2000]]);
        if ($error !== null) {
            return $error;
        }
        Commentaire::save($this->pdo, $id, (int) $user['id'], $note, $text);
        flash('success', 'Ton avis est publié.');
        $this->redirect("details.php?id=$id");
    }

    private function form(?int $id, array $values, array $catalogues): void
    {
        $error = null;
        if ($this->submitted()) {
            $values = $this->input();
            $catalogues = posted_ids('catalogues');
            $error = $this->invalid($values) ?? $this->save($id, $values, $catalogues);
        }
        $this->render('ressource_form', $id === null ? 'Ajouter une œuvre' : 'Modifier l’œuvre',
            compact('id', 'values', 'catalogues', 'error') + ['allCatalogues' => Catalogue::all($this->pdo)], $error ? 422 : 200);
    }

    private function input(): array
    {
        $fields = [...array_keys(self::LIMITS + self::BOOK_LIMITS + self::FILM_LIMITS + self::NUMBERS), 'typeRessource', 'typeLivre', 'prix'];
        return array_combine($fields, array_map('posted', $fields));
    }

    private function invalid(array $values): ?string
    {
        if (!in_array($values['typeRessource'], Ressource::TYPES, true)) {
            return 'Choisis un type : livre ou film.';
        }
        $isBook = $values['typeRessource'] === 'Livre';
        $error = $this->check($values, self::LIMITS + ($isBook ? self::BOOK_LIMITS : self::FILM_LIMITS));
        if ($error !== null) {
            return $error;
        }
        if ($isBook && !in_array($values['typeLivre'], Ressource::BOOK_KINDS, true)) {
            return 'Choisis un format de livre.';
        }
        foreach (self::NUMBERS as $field => [$label, $min, $max]) {
            $options = ['options' => ['min_range' => $min, 'max_range' => $max]];
            if ($values[$field] !== '' && filter_var($values[$field], FILTER_VALIDATE_INT, $options) === false) {
                return "$label doit être un nombre entre $min et $max.";
            }
        }
        if ($values['prix'] !== '' && !preg_match('/^\d{1,4}([.,]\d{1,2})?$/', $values['prix'])) {
            return 'Le prix doit ressembler à 12,90.';
        }
        if ($values['image_url'] !== '' && !preg_match('#^https?://#i', $values['image_url'])) {
            return 'L’adresse de l’image doit commencer par http:// ou https://.';
        }
        return null;
    }

    private function save(?int $id, array $values, array $catalogues): string
    {
        // Un champ laissé vide est « inconnu », pas zéro ni un texte vide : deux livres sans ISBN peuvent cohabiter.
        $clean = array_map(static fn(string $value) => $value === '' ? null : $value, $values);
        $clean['prix'] = $clean['prix'] === null ? null : str_replace(',', '.', $clean['prix']);
        try {
            $saved = Ressource::save($this->pdo, $id, $clean, $catalogues, (int) $this->user['id']);
        } catch (PDOException $problem) {
            return Model::isDuplicate($problem) ? 'Cet ISBN appartient déjà à un autre livre.' : throw $problem;
        }
        flash('success', $id === null ? 'Œuvre ajoutée.' : 'Modifications enregistrées.');
        $this->redirect("details.php?id=$saved");
    }
}
