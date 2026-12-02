# Campaignlog

Campaignlog names a campaign, the channel, the spend, and the result you can point at.

![List of Campaign Tracker records in Campaignlog](docs/screenshots/list.svg)

![New Campaigns form in Campaignlog](docs/screenshots/form.svg)

![Pocket view of Campaignlog](docs/screenshots/pocket.svg)

Campaignlog is the Campaign Tracker for a person in Busan. The only working list in the admin is **Campaigns**. Records live in `campaigns`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Campaignlog when they need campaign written down before the day moves on. Campaignlog names a campaign, the channel, the spend, and the result you can point at. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Campaigns, and add a row. Each row is one campaign tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Campaignlog screens, not a shared mock. The list shows saved rows. The form shows a new campaigns entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Campaign, Channel, Spend, Result.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Campaign | `name` | string | free value |
| Channel | `channel` | string | free value |
| Spend | `spend` | decimal | free value |
| Result | `result` | string | free value |

- **Campaign** (`name`) is the string a person fills when they are working in Campaignlog. On the Campaigns screen it is not optional decoration. Example: Campaign 1.
- **Channel** (`channel`) is the string a person fills when they are working in Campaignlog. On the Campaigns screen it is not optional decoration. Example: Channel 1.
- **Spend** (`spend`) is the decimal a person fills when they are working in Campaignlog. On the Campaigns screen it is not optional decoration. Example: 18.50.
- **Result** (`result`) is the string a person fills when they are working in Campaignlog. On the Campaigns screen it is not optional decoration. Example: Result 1.

## Sample entries

| Campaign | Channel | Spend | Result |
| --- | --- | --- | --- |
| Campaign 1 | Channel 1 | 18.50 | Result 1 |
| Campaign 2 | Channel 2 | 36.50 | Result 2 |
| Campaign 3 | Channel 3 | 54.50 | Result 3 |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many campaigns rows exist.
3. Open **Campaigns**.
4. Create a row. Start with **Campaign**.
5. Fill Channel, Spend, Result.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Campaignlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on campaign tracker.

## Later

- Export the `campaigns` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Channel** falls due.
- Let two people share one Campaignlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open campaigns rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

