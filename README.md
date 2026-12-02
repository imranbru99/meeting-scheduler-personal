# Meetme

Meetme is a person you will see, when, where, and what you need from them.

![List of Meeting Scheduler Personal records in Meetme](docs/screenshots/list.svg)

![New Meets form in Meetme](docs/screenshots/form.svg)

![Pocket view of Meetme](docs/screenshots/pocket.svg)

Meetme is the Meeting Scheduler Personal for a person in Lisbon. The only working list in the admin is **Meets**. Records live in `personal_meets`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Meetme when they need person written down before the day moves on. Meetme is a person you will see, when, where, and what you need from them. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Meets, and add a row. Each row is one meeting scheduler personal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Meetme screens, not a shared mock. The list shows saved rows. The form shows a new meets entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, When, Where, What you need.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| When | `when_at` | datetime | free value |
| Where | `where` | string | free value |
| What you need | `need` | text | free value |

- **Person** (`person`) is the string a person fills when they are working in Meetme. On the Meets screen it is not optional decoration. Example: Person 1.
- **When** (`when_at`) is the datetime a person fills when they are working in Meetme. On the Meets screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Where** (`where`) is the string a person fills when they are working in Meetme. On the Meets screen it is not optional decoration. Example: Where 1.
- **What you need** (`need`) is the text a person fills when they are working in Meetme. On the Meets screen it is not optional decoration. Example: Notes for what you need on record 1..

## A worked week

| Person | When | Where | What you need |
| --- | --- | --- | --- |
| Person 1 | 2026-12-02 07:30 | Where 1 | Notes for what you need on record 1. |
| Person 2 | 2026-12-03 08:30 | Where 2 | Notes for what you need on record 2. |
| Person 3 | 2026-12-04 09:30 | Where 3 | Notes for what you need on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many meets rows exist.
3. Open **Meets**.
4. Create a row. Start with **Person**.
5. Fill When, Where, What you need.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Meetme does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on meeting scheduler personal.

## Road ahead

- Export the `personal_meets` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **When** falls due.
- Let two people share one Meetme login without overwriting each other's last edit.
- Add a quiet weekly email that lists open meets rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

