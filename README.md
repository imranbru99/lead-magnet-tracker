# Magnetlog

Magnetlog tracks a lead magnet, the downloads, and the list it feeds.

![List of Lead Magnet Tracker records in Magnetlog](docs/screenshots/list.svg)

![New Magnets form in Magnetlog](docs/screenshots/form.svg)

![Pocket view of Magnetlog](docs/screenshots/pocket.svg)

Magnetlog is the Lead Magnet Tracker for a person in Medellin. The only working list in the admin is **Magnets**. Records live in `lead_magnets`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Magnetlog when they need magnet written down before the day moves on. Magnetlog tracks a lead magnet, the downloads, and the list it feeds. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Magnets, and add a row. Each row is one lead magnet tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Magnetlog screens, not a shared mock. The list shows saved rows. The form shows a new magnets entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Magnet, Downloads, Feeds list, Live.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Magnet | `name` | string | free value |
| Downloads | `downloads` | int | free value |
| Feeds list | `feeds` | string | free value |
| Live | `live` | bool | free value |

- **Magnet** (`name`) is the string a person fills when they are working in Magnetlog. On the Magnets screen it is not optional decoration. Example: Magnet 1.
- **Downloads** (`downloads`) is the int a person fills when they are working in Magnetlog. On the Magnets screen it is not optional decoration. Example: 3.
- **Feeds list** (`feeds`) is the string a person fills when they are working in Magnetlog. On the Magnets screen it is not optional decoration. Example: Feeds list 1.
- **Live** (`live`) is the bool a person fills when they are working in Magnetlog. On the Magnets screen it is not optional decoration. Example: yes.

## Sample entries

| Magnet | Downloads | Feeds list | Live |
| --- | --- | --- | --- |
| Magnet 1 | 3 | Feeds list 1 | yes |
| Magnet 2 | 7 | Feeds list 2 | no |
| Magnet 3 | 11 | Feeds list 3 | yes |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many magnets rows exist.
3. Open **Magnets**.
4. Create a row. Start with **Magnet**.
5. Fill Downloads, Feeds list, Live.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Magnetlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on lead magnet tracker.

## Later

- Export the `lead_magnets` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Downloads** falls due.
- Let two people share one Magnetlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open magnets rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

