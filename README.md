# Library Management System

A book borrowing system for a small library, written in plain PHP with MySQLi.
Two roles — librarian and student — with the full loan lifecycle between them.

## The loan lifecycle

The part worth looking at is that nothing moves without approval. A student
raises a request; a librarian accepts or rejects it. That applies to all three
operations, so the librarian's queue is the single place the collection changes:

```
student: issue request   →  librarian: accept / reject  →  book marked issued
student: renew request   →  librarian: accept / reject  →  due date extended
student: return request  →  librarian: accept          →  book back in stock
```

Every transition is written to `record`, so a book's history is reconstructable
rather than inferred from its current state.

## Schema

Seven tables: `user`, `book`, `author`, `record`, `message`, `renew`, `return`.
Requests live in their own tables rather than as status flags on `book`, which
keeps a pending request from mutating the collection before anyone approves it.

Full schema in [`database/init.sql`](database/init.sql).

## Pages

**Librarian** — add and edit books, browse and search the collection, manage
students, and four request queues (issue, renew, return, plus rejections).

**Student** — browse and search, request an issue, renew or return, borrowing
history, profile, and messages.

## Running it

```bash
# MySQL/MariaDB
mysql -u root library < database/init.sql
```

Point `dbconn.php` at your database and serve the directory with PHP 8.x. It
was built against XAMPP and now runs in a `php:8.2-apache` container; it needs
no build step, no package manager, and no framework.

## Notes

Built as a coursework project and kept as a reference for the request/approval
pattern, which turns up constantly in small-business software. It is deliberately
plain: raw MySQLi, Bootstrap, no ORM, no router.
