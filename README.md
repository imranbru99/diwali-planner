# Deepavalihome

Deepavalihome plans one house for Diwali: the lamps, the Lakshmi puja time, and the guests who will come for the meal.

![List in Deepavalihome](docs/screenshots/list.svg)

![Form in Deepavalihome](docs/screenshots/form.svg)

![Pocket view of Deepavalihome](docs/screenshots/pocket.svg)

Deepavalihome is a Hinduism desk for **Diwali Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Diwali** and **Families**.

## The practice

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Deepavalihome, that week is not a banner. You open **Diwali** and write **House** while the date is still true. Deepavalihome plans one house for Diwali: the lamps, the Lakshmi puja time, and the guests who will come for the meal.

## Visuals

The three pictures are this product. The list shows saved diwali rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| House | `house_name` | string | written by the steward |
| Lakshmi puja | `puja_on` | datetime | written by the steward |
| Lamps | `lamp_count` | int | written by the steward |
| Guests | `guests` | string | written by the steward |
| Rangoli done | `rangoli` | bool | written by the steward |
| Sweets | `sweets` | string | written by the steward |
| Note | `note` | text | written by the steward |

**House.** On the Diwali form this is the string a steward fills for Deepavalihome. A saved example from the seeder looks like: House 1.

**Lakshmi puja.** On the Diwali form this is the datetime a steward fills for Deepavalihome. A saved example from the seeder looks like: 2026-12-02 07:30.

**Lamps.** On the Diwali form this is the int a steward fills for Deepavalihome. A saved example from the seeder looks like: 3.

**Guests.** On the Diwali form this is the string a steward fills for Deepavalihome. A saved example from the seeder looks like: Guests 1.

**Rangoli done.** On the Diwali form this is the bool a steward fills for Deepavalihome. A saved example from the seeder looks like: yes.

**Sweets.** On the Diwali form this is the string a steward fills for Deepavalihome. A saved example from the seeder looks like: Sweets 1.

**Note.** On the Diwali form this is the text a steward fills for Deepavalihome. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| House | Lakshmi puja | Lamps | Guests | Rangoli done | Sweets | Note |
| --- | --- | --- | --- | --- | --- | --- |
| House 1 | 2026-12-02 07:30 | 3 | Guests 1 | yes | Sweets 1 | Notes for note on record 1. |
| House 2 | 2026-12-03 08:30 | 7 | Guests 2 | no | Sweets 2 | Notes for note on record 2. |
| House 3 | 2026-12-04 09:30 | 11 | Guests 3 | yes | Sweets 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Diwali can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts diwali rows and families.
3. Open **Diwali**. Edit a seeded row or create one.
4. Fill House, Lakshmi puja, Lamps, Guests, Rangoli done, Sweets, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Deepavalihome does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `diwali_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Lakshmi puja** falls due.
- Let two people edit the same Deepavalihome row without overwriting each other’s last note.
- Keep a weekly digest that lists open diwali rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

