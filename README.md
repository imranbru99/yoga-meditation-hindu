# Yogashala

Yogashala logs a sit or asana practice, the teacher, the minutes, and whether the breath stayed even.

![List in Yogashala](docs/screenshots/list.svg)

![Form in Yogashala](docs/screenshots/form.svg)

![Pocket view of Yogashala](docs/screenshots/pocket.svg)

Yogashala is a Hinduism desk for **Yoga and Meditation Hindu**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Practice** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Yogashala, that week is not a banner. You open **Practice** and write **Practice** while the date is still true. Yogashala logs a sit or asana practice, the teacher, the minutes, and whether the breath stayed even.

## Screens

The three pictures are this product. The list shows saved practice rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Practice | `practice_name` | string | written by the steward |
| Date | `sat_on` | date | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Breath even | `breath_even` | bool | written by the steward |
| Style | `style` | select | hatha, ashtanga, japa, silent |
| Note | `note` | text | written by the steward |

**Practice.** On the Practice form this is the string a steward fills for Yogashala. A saved example from the seeder looks like: Practice 1.

**Date.** On the Practice form this is the date a steward fills for Yogashala. A saved example from the seeder looks like: 2026-12-02.

**Teacher.** On the Practice form this is the string a steward fills for Yogashala. A saved example from the seeder looks like: Teacher 1.

**Minutes.** On the Practice form this is the int a steward fills for Yogashala. A saved example from the seeder looks like: 3.

**Breath even.** On the Practice form this is the bool a steward fills for Yogashala. A saved example from the seeder looks like: yes.

**Style.** On the Practice form this is the select a steward fills for Yogashala. A saved example from the seeder looks like: hatha.

**Note.** On the Practice form this is the text a steward fills for Yogashala. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Practice | Date | Teacher | Minutes | Breath even | Style | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Practice 1 | 2026-12-02 | Teacher 1 | 3 | yes | hatha | Notes for note on record 1. |
| Practice 2 | 2026-12-03 | Teacher 2 | 7 | no | ashtanga | Notes for note on record 2. |
| Practice 3 | 2026-12-04 | Teacher 3 | 11 | yes | japa | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Practice can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts practice rows and families.
3. Open **Practice**. Edit a seeded row or create one.
4. Fill Practice, Date, Teacher, Minutes, Breath even, Style, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Yogashala does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `yoga_sits` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Yogashala row without overwriting each other’s last note.
- Keep a weekly digest that lists open practice rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

