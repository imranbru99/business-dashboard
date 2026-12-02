# Bizpulse

Bizpulse is a week for the owner: revenue, costs, and the decision waiting.

![List of Business Dashboard records in Bizpulse](docs/screenshots/list.svg)

![New Business form in Bizpulse](docs/screenshots/form.svg)

![Pocket view of Bizpulse](docs/screenshots/pocket.svg)

Bizpulse is the Business Dashboard for a person in Lagos. The only working list in the admin is **Business**. Records live in `biz_pulses`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Bizpulse when they need week written down before the day moves on. Bizpulse is a week for the owner: revenue, costs, and the decision waiting. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Business, and add a row. Each row is one business dashboard entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Bizpulse screens, not a shared mock. The list shows saved rows. The form shows a new business entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week, Revenue, Costs, Decision waiting.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week | `week_of` | date | free value |
| Revenue | `revenue` | decimal | free value |
| Costs | `costs` | decimal | free value |
| Decision waiting | `decision` | string | free value |

- **Week** (`week_of`) is the date a person fills when they are working in Bizpulse. On the Business screen it is not optional decoration. Example: 2026-12-02.
- **Revenue** (`revenue`) is the decimal a person fills when they are working in Bizpulse. On the Business screen it is not optional decoration. Example: 18.50.
- **Costs** (`costs`) is the decimal a person fills when they are working in Bizpulse. On the Business screen it is not optional decoration. Example: 18.50.
- **Decision waiting** (`decision`) is the string a person fills when they are working in Bizpulse. On the Business screen it is not optional decoration. Example: Decision waiting 1.

## Three saved records

| Week | Revenue | Costs | Decision waiting |
| --- | --- | --- | --- |
| 2026-12-02 | 18.50 | 18.50 | Decision waiting 1 |
| 2026-12-03 | 36.50 | 36.50 | Decision waiting 2 |
| 2026-12-04 | 54.50 | 54.50 | Decision waiting 3 |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many business rows exist.
3. Open **Business**.
4. Create a row. Start with **Week**.
5. Fill Revenue, Costs, Decision waiting.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Bizpulse does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on business dashboard.

## What ships next

- Export the `biz_pulses` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Revenue** falls due.
- Let two people share one Bizpulse login without overwriting each other's last edit.
- Add a quiet weekly email that lists open business rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

