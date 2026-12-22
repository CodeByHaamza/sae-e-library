"""Joue le site par HTTP, comme un navigateur, contre une vraie base.

    python3 tests/test_http.py http://127.0.0.1:8080

Bibliothèque standard seulement. Chaque lancement crée ses propres comptes et ses propres œuvres.
"""

import http.cookiejar
import json
import re
import sys
import time
import unittest
import urllib.error
import urllib.parse
import urllib.request

BASE = sys.argv.pop(1).rstrip("/") if len(sys.argv) > 1 and sys.argv[1].startswith("http") else "http://127.0.0.1:8080"
SUFFIX = f"{int(time.time() * 1000) % 10**9}"
PNG = bytes.fromhex(
    "89504e470d0a1a0a0000000d49484452000000010000000108060000001f15c489"
    "0000000d49444154789c6360606060000000050001a5f645400000000049454e44ae426082")


class Browser:
    """Une session : ses cookies, et le jeton CSRF de la dernière page lue."""

    def __init__(self):
        self.opener = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
        self.token = ""

    def open(self, path, data=None, headers=None):
        body = urllib.parse.urlencode(data, doseq=True).encode() if isinstance(data, dict) else data
        request = urllib.request.Request(f"{BASE}/{path}", body, headers or {})
        try:
            answer = self.opener.open(request, timeout=10)
        except urllib.error.HTTPError as error:
            answer = error
        text = answer.read().decode()
        found = re.search(r'name="csrf_token" value="(\w+)"', text)
        self.token = found[1] if found else self.token
        self.url = answer.geturl()
        return answer.status, text

    def post(self, path, token=None, **data):
        return self.open(path, {"csrf_token": self.token if token is None else token, **data})

    def register(self, prenom, nom="Test"):
        self.open("register.php")
        self.email = f"{prenom.lower()}{SUFFIX}{id(self) % 9999}@test.local"
        self.post("register.php", nom=nom, prenom=prenom, email=self.email, password="motdepasse")
        assert "Mon profil" in self.open("index.php")[1], "inscription refusée"
        return self

    def login(self, email, password="password"):
        self.open("login.php")
        self.post("login.php", email=email, password=password)
        return self


def admin():
    return Browser().login("admin@elibrary.com")


def librarian():
    return Browser().login("marie.dupont@elibrary.com")


def book(**changes):
    return {"titre": f"Livre {SUFFIX}", "typeRessource": "Livre", "genre": "Essai", "themes": "Tests",
            "anneeProduction": "1999", "paysIntrigue": "France", "image_url": "", "auteur": "Ada Testeuse",
            "editeur": "", "nbrPage": "", "isbn": "", "typeLivre": "Essai", "synopsis": "",
            "castingEtInfoTechnique": "", "duree": "", **changes}


def find(title):
    """L'identifiant de l'œuvre dont le titre est exactement celui-là."""
    results = json.loads(Browser().open("search.php?q=" + urllib.parse.quote(title))[1])
    return next((r["id"] for r in results if r["titre"] == title), None)


def user_id(browser, email):
    """L'administration donne l'identifiant d'un compte à partir de son nom de famille."""
    page = browser.open("admin.php")[1]
    row = next(r for r in re.findall(r"<tr.*?</tr>", page, re.S) if email in r)
    return re.search(r"action=details&(?:amp;)?id=(\d+)", row)[1]


class ELibraryTest(unittest.TestCase):

    # --- Ce qui modifie des données : POST et jeton ---

    def test_a_link_never_changes_anything(self):
        staff = librarian()
        title = f"Fragile {SUFFIX}"
        staff.open("ajout.php")
        staff.post("ajout.php", **book(titre=title))
        ident = find(title)
        self.assertIsNotNone(ident)
        staff.open(f"supprimer.php?id={ident}")
        self.assertEqual(ident, find(title), "un simple lien a supprimé une œuvre")
        staff.open("selection_manage.php?delete=1")
        staff.open("catalogue_manage.php?delete=1")
        self.assertIn("selection_edit.php?id=1\"", staff.open("selection_manage.php")[1])
        self.assertIn("catalogue_edit.php?id=1\"", staff.open("catalogue_manage.php")[1])
        staff.open("logout.php")
        self.assertIn("Mon profil", staff.open("index.php")[1], "un simple lien a fermé la session")

    def test_a_link_never_changes_an_account(self):
        boss = admin()
        name = f"Cible{SUFFIX}"
        Browser().register("Cible", nom=name)
        ident = user_id(boss, name)
        for action in ("promote", "delete"):
            boss.open(f"admin.php?action={action}&id={ident}")
            row = next((r for r in re.findall(r"<tr.*?</tr>", boss.open("admin.php")[1], re.S) if name in r), "")
            self.assertIn("Normal", row, action)

    def test_every_form_needs_its_token(self):
        staff = librarian()
        name = f"Sans jeton {SUFFIX}"
        for path, fields in {
            "catalogue_create.php": {"nom": name, "description": "x"},
            "ajout_selection.php": {"nom": name, "description": "x"},
            "ajout.php": book(titre=name),
            "profile.php": {"delete_avatar": "1"},
            "details.php?id=8": {"note": "1", "commentaire": name},
        }.items():
            status, _ = staff.post(path, token="faux", **fields)
            self.assertEqual(403, status, path)
        self.assertNotIn(name, staff.open("catalogue_manage.php")[1] + staff.open("selection_manage.php")[1])

    # --- Droits ---

    def test_readers_stay_out_of_the_back_office(self):
        reader = Browser().register("Lea")
        for path in ("gestion.php", "ajout.php", "modifier.php?id=8", "catalogue_edit.php?id=1", "selection_manage.php",
                     "admin.php"):
            status, page = reader.open(path)
            self.assertEqual(403, status, path)
            self.assertNotIn("Fatal error", page)
        self.assertEqual(403, librarian().open("admin.php")[0])

    def test_visitors_are_sent_to_the_login_page(self):
        for path in ("gestion.php", "profile.php", "admin.php"):
            visitor = Browser()
            visitor.open(path)
            self.assertTrue(visitor.url.endswith("login.php"), path)

    def test_rights_follow_the_account_at_once(self):
        boss = admin()
        name = f"Promu{SUFFIX}"
        reader = Browser().register("Promu", nom=name)
        ident = user_id(boss, name)
        boss.open("admin.php")
        boss.post("admin.php?action=promote", id=ident)
        self.assertEqual(200, reader.open("gestion.php")[0], "la promotion attend la prochaine connexion")
        boss.open("admin.php")
        boss.post("admin.php?action=demote", id=ident)
        self.assertEqual(403, reader.open("gestion.php")[0], "l'ancien rôle reste valable")
        boss.open("admin.php")
        boss.post("admin.php?action=delete", id=ident)
        self.assertNotIn("Mon profil", reader.open("index.php")[1], "un compte supprimé reste connecté")

    def test_an_admin_cannot_lock_themselves_out(self):
        boss = admin()
        boss.open("admin.php")
        for action in ("demote", "delete", "mute"):
            boss.post(f"admin.php?action={action}", id="1", raison="oups")
            self.assertEqual(200, boss.open("admin.php")[0], action)

    # --- Recherche et rayons ---

    def test_filters_search_by_keyword(self):
        status, page = Browser().open("ressources.php?q=Dune")
        self.assertEqual(200, status)
        self.assertNotIn("Fatal error", page)
        self.assertIn("Dune", page)
        self.assertNotIn("Titanic", page)

    def test_filters_combine_theme_year_and_type(self):
        page = Browser().open("ressources.php?type=Livre&theme=magie&annee_max=1960")[1]
        self.assertIn("Seigneur des Anneaux", page)
        self.assertNotIn("Harry Potter", page)

    def test_search_finds_an_author_and_treats_wildcards_as_text(self):
        titles = [r["titre"] for r in json.loads(Browser().open("search.php?q=herbert")[1])]
        self.assertIn("Dune", titles)
        self.assertEqual([], json.loads(Browser().open("search.php?q=%25%25")[1]))

    def test_the_header_search_shows_results(self):
        page = Browser().open("index.php")[1]
        action = re.search(r'<form[^>]*action="([^"]+)"[^>]*role="search"|<form action="([^"]+)" method="GET" class="search-bar"', page)
        results = Browser().open((action[1] or action[2]) + "?q=Dune")[1]
        self.assertIn("Dune", results)
        self.assertNotIn("Titanic", results)

    def test_details_show_the_themes(self):
        self.assertIn("genre.php?name=", Browser().open("details.php?id=1")[1])
        self.assertIn("Quête", Browser().open("details.php?id=1")[1])

    def test_odd_addresses_answer_properly(self):
        for path in ("details.php?id=999999", "details.php?id[]=1", "catalogue_edit.php?id=0", "genre.php"):
            status, page = librarian().open(path)
            self.assertEqual(404, status, path)
            self.assertNotRegex(page, r"Warning|Fatal error|Uncaught")
        for path in ("ressources.php?q[]=a&note_min[]=1", "search.php?q[]=a", "details.php?id=8&sort[]=x"):
            status, page = Browser().open(path)
            self.assertEqual(200, status, path)
            self.assertNotRegex(page, r"Warning|Fatal error|Uncaught")

    # --- Œuvres ---

    def test_two_books_without_isbn(self):
        staff = librarian()
        for number in (1, 2):
            staff.open("ajout.php")
            status, page = staff.post("ajout.php", **book(titre=f"Sans ISBN {number} {SUFFIX}"))
            self.assertEqual(200, status, page[:300])
            self.assertIsNotNone(find(f"Sans ISBN {number} {SUFFIX}"))

    def test_a_refused_book_leaves_nothing_behind(self):
        staff = librarian()
        isbn = f"978{SUFFIX}"
        staff.open("ajout.php")
        staff.post("ajout.php", **book(titre=f"Original {SUFFIX}", isbn=isbn))
        staff.open("ajout.php")
        status, page = staff.post("ajout.php", **book(titre=f"Copie {SUFFIX}", isbn=isbn, auteur="Quelqu'un d'autre"))
        self.assertEqual(422, status)
        self.assertIn("ISBN", page)
        self.assertIn(f"Copie {SUFFIX}", page, "la saisie est perdue")
        self.assertIsNone(find(f"Copie {SUFFIX}"))
        self.assertIn("Ada Testeuse", staff.open(f"details.php?id={find(f'Original {SUFFIX}')}")[1])

    def test_a_book_can_become_a_film_and_keep_its_catalogues(self):
        staff = librarian()
        title = f"Adaptation {SUFFIX}"
        staff.open("ajout.php")
        staff.post("ajout.php", **book(titre=title, **{"catalogues[]": ["1", "2"]}))
        ident = find(title)
        staff.open(f"modifier.php?id={ident}")
        staff.post(f"modifier.php?id={ident}", **book(
            titre=title, typeRessource="Film", synopsis="Le livre, en images.", duree="95", **{"catalogues[]": ["1", "2"]}))
        page = staff.open(f"details.php?id={ident}")[1]
        self.assertIn("Le livre, en images.", page)
        self.assertIn("95 min", page)
        catalogue = staff.open("catalogue.php")[1]
        self.assertEqual(2, len(set(re.findall(r'<section[^>]*id="rayon-(\d+)"(?:(?!</section>).)*?details\.php\?id=%s"' % ident, catalogue, re.S))))
        staff.open("gestion.php")
        staff.post("supprimer.php", id=ident)
        self.assertIsNone(find(title))

    def test_fields_too_long_are_refused_politely(self):
        staff = librarian()
        staff.open("ajout.php")
        self.assertEqual(422, staff.post("ajout.php", **book(titre="x" * 300))[0])
        staff.open("catalogue_create.php")
        self.assertEqual(422, staff.post("catalogue_create.php", nom="Classiques littéraires", description="déjà pris")[0])

    def test_a_catalogue_survives_the_librarian_who_made_it(self):
        boss = admin()
        name = f"Partante{SUFFIX}"
        staff = Browser().register("Partante", nom=name)
        ident = user_id(boss, name)
        boss.open("admin.php")
        boss.post("admin.php?action=promote", id=ident)
        staff.login(staff.email, "motdepasse")
        staff.open("catalogue_create.php")
        staff.post("catalogue_create.php", nom=f"Rayon {SUFFIX}", description="Reste après son départ")
        boss.open("admin.php")
        boss.post("admin.php?action=delete", id=ident)
        self.assertNotIn(name, boss.open("admin.php")[1])
        self.assertIn(f"Rayon {SUFFIX}", boss.open("catalogue_manage.php")[1])

    # --- Avis ---

    def test_a_review_belongs_to_its_author_even_with_the_same_name(self):
        first, second = Browser().register("Sosie"), Browser().register("Sosie")
        first.open("details.php?id=30")
        first.post("details.php?id=30", note="4", commentaire=f"Premier avis {SUFFIX}")
        self.assertIn('value="delete"', first.open("details.php?id=30")[1])
        self.assertNotIn('value="delete"', second.open("details.php?id=30")[1])
        first.post("details.php?id=30", action="delete")
        self.assertNotIn(f"Premier avis {SUFFIX}", first.open("details.php?id=30")[1])

    def test_a_muted_reader_cannot_write(self):
        boss = admin()
        name = f"Bavard{SUFFIX}"
        reader = Browser().register("Bavard", nom=name)
        ident = user_id(boss, name)
        boss.open("admin.php")
        boss.post(f"admin.php?action=mute&id={ident}", id=ident, raison="<b>spam</b>")
        reader.open("details.php?id=31")
        reader.post("details.php?id=31", note="5", commentaire=f"Encore moi {SUFFIX}")
        page = reader.open("details.php?id=31")[1]
        self.assertNotIn(f"Encore moi {SUFFIX}", page)
        self.assertIn("&lt;b&gt;spam", page)

    # --- Compte ---

    def test_an_avatar_must_be_an_image(self):
        reader = Browser().register("Photo")

        def send(name, content):
            reader.open("profile.php")
            border = "----essai"
            body = (f'--{border}\r\nContent-Disposition: form-data; name="csrf_token"\r\n\r\n{reader.token}\r\n'
                    f'--{border}\r\nContent-Disposition: form-data; name="avatar"; filename="{name}"\r\n\r\n').encode()
            reader.open("profile.php", body + content + f"\r\n--{border}--\r\n".encode(),
                        {"Content-Type": f"multipart/form-data; boundary={border}"})
            return re.search(r"uploads/avatars/([\w.]+)", reader.open("profile.php")[1])

        self.assertIsNone(send("piege.png", b"<?php echo 1;"))
        self.assertRegex(send("photo.php", PNG)[1], r"\.png$")

    def test_the_session_changes_at_login(self):
        browser = Browser()
        jar = next(h for h in browser.opener.handlers if hasattr(h, "cookiejar")).cookiejar
        browser.open("login.php")
        before = {c.value for c in jar}
        browser.post("login.php", email="jean.martin@elibrary.com", password="password")
        self.assertTrue(before.isdisjoint({c.value for c in jar}))


if __name__ == "__main__":
    unittest.main()
