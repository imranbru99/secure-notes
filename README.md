# Locknote

Locknote is a note marked locked, with a topic and the date you last opened it.

![List of Secure Notes records in Locknote](docs/screenshots/list.svg)

![New Locked form in Locknote](docs/screenshots/form.svg)

![Pocket view of Locknote](docs/screenshots/pocket.svg)

Locknote is the Secure Notes for a person in Lisbon. The only working list in the admin is **Locked**. Records live in `secure_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Locknote when they need topic written down before the day moves on. Locknote is a note marked locked, with a topic and the date you last opened it. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Locked, and add a row. Each row is one secure notes entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Locknote screens, not a shared mock. The list shows saved rows. The form shows a new locked entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Topic, Body, Locked, Last opened.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Topic | `topic` | string | free value |
| Body | `body` | text | free value |
| Locked | `locked` | bool | free value |
| Last opened | `opened_on` | date | free value |

- **Topic** (`topic`) is the string a person fills when they are working in Locknote. On the Locked screen it is not optional decoration. Example: Topic 1.
- **Body** (`body`) is the text a person fills when they are working in Locknote. On the Locked screen it is not optional decoration. Example: Notes for body on record 1..
- **Locked** (`locked`) is the bool a person fills when they are working in Locknote. On the Locked screen it is not optional decoration. Example: yes.
- **Last opened** (`opened_on`) is the date a person fills when they are working in Locknote. On the Locked screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| Topic | Body | Locked | Last opened |
| --- | --- | --- | --- |
| Topic 1 | Notes for body on record 1. | yes | 2026-12-02 |
| Topic 2 | Notes for body on record 2. | no | 2026-12-03 |
| Topic 3 | Notes for body on record 3. | yes | 2026-12-04 |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many locked rows exist.
3. Open **Locked**.
4. Create a row. Start with **Topic**.
5. Fill Body, Locked, Last opened.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Locknote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on secure notes.

## What ships next

- Export the `secure_notes` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Body** falls due.
- Let two people share one Locknote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open locked rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

