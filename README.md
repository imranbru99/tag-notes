# Tagpage

Tagpage files a note under two tags you type, plus a body and a favorite flag.

![List of Tag Notes records in Tagpage](docs/screenshots/list.svg)

![New Tags form in Tagpage](docs/screenshots/form.svg)

![Pocket view of Tagpage](docs/screenshots/pocket.svg)

Tagpage is the Tag Notes for a person in Chattogram. The only working list in the admin is **Tags**. Records live in `tag_notes`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Tagpage when they need title written down before the day moves on. Tagpage files a note under two tags you type, plus a body and a favorite flag. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Tags, and add a row. Each row is one tag notes entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Tagpage screens, not a shared mock. The list shows saved rows. The form shows a new tags entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Tag, Second tag, Body.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Tag | `tag_a` | string | free value |
| Second tag | `tag_b` | string | free value |
| Body | `body` | text | free value |
| Favorite | `favorite` | bool | free value |

- **Title** (`title`) is the string a person fills when they are working in Tagpage. On the Tags screen it is not optional decoration. Example: Title 1.
- **Tag** (`tag_a`) is the string a person fills when they are working in Tagpage. On the Tags screen it is not optional decoration. Example: Tag 1.
- **Second tag** (`tag_b`) is the string a person fills when they are working in Tagpage. On the Tags screen it is not optional decoration. Example: Second tag 1.
- **Body** (`body`) is the text a person fills when they are working in Tagpage. On the Tags screen it is not optional decoration. Example: Notes for body on record 1..
- **Favorite** (`favorite`) is the bool a person fills when they are working in Tagpage. On the Tags screen it is not optional decoration. Example: yes.

## Sample entries

| Title | Tag | Second tag | Body | Favorite |
| --- | --- | --- | --- | --- |
| Title 1 | Tag 1 | Second tag 1 | Notes for body on record 1. | yes |
| Title 2 | Tag 2 | Second tag 2 | Notes for body on record 2. | no |
| Title 3 | Tag 3 | Second tag 3 | Notes for body on record 3. | yes |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many tags rows exist.
3. Open **Tags**.
4. Create a row. Start with **Title**.
5. Fill Tag, Second tag, Body, Favorite.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Tagpage does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on tag notes.

## Later

- Export the `tag_notes` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Tag** falls due.
- Let two people share one Tagpage login without overwriting each other's last edit.
- Add a quiet weekly email that lists open tags rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

