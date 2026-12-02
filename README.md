# Pipelane

Pipelane moves a deal across stages and records the amount and the blocker.

![List of Sales Pipeline records in Pipelane](docs/screenshots/list.svg)

![New Pipeline form in Pipelane](docs/screenshots/form.svg)

![Pocket view of Pipelane](docs/screenshots/pocket.svg)

Pipelane is the Sales Pipeline for a person in Colombo. The only working list in the admin is **Pipeline**. Records live in `pipeline_deals`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Pipelane when they need deal written down before the day moves on. Pipelane moves a deal across stages and records the amount and the blocker. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Pipeline, and add a row. Each row is one sales pipeline entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Pipelane screens, not a shared mock. The list shows saved rows. The form shows a new pipeline entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Deal, Stage, Amount, Blocker.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Deal | `deal` | string | free value |
| Stage | `stage` | select | new, talking, proposal, won, lost |
| Amount | `amount` | decimal | free value |
| Blocker | `blocker` | string | free value |

- **Deal** (`deal`) is the string a person fills when they are working in Pipelane. On the Pipeline screen it is not optional decoration. Example: Deal 1.
- **Stage** (`stage`) is the select a person fills when they are working in Pipelane. On the Pipeline screen it is not optional decoration. Example: new.
- **Amount** (`amount`) is the decimal a person fills when they are working in Pipelane. On the Pipeline screen it is not optional decoration. Example: 18.50.
- **Blocker** (`blocker`) is the string a person fills when they are working in Pipelane. On the Pipeline screen it is not optional decoration. Example: Blocker 1.

## A worked week

| Deal | Stage | Amount | Blocker |
| --- | --- | --- | --- |
| Deal 1 | new | 18.50 | Blocker 1 |
| Deal 2 | talking | 36.50 | Blocker 2 |
| Deal 3 | proposal | 54.50 | Blocker 3 |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many pipeline rows exist.
3. Open **Pipeline**.
4. Create a row. Start with **Deal**.
5. Fill Stage, Amount, Blocker.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Pipelane does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on sales pipeline.

## Road ahead

- Export the `pipeline_deals` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Stage** falls due.
- Let two people share one Pipelane login without overwriting each other's last edit.
- Add a quiet weekly email that lists open pipeline rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

