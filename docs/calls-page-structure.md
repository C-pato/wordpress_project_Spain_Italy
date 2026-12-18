# Calls page structure (Task 1.1 - Axel)

Analysis of the Erasmus+ calls page, so members 2, 3 and 4 work with the same names.

## 1. What the page shows

The calls page is one WordPress page with the shortcode `[erasmus_calls]`.
It has two big sections and each one is split in two:

| Section        | Open calls (deadline today or later) | Past calls (deadline already passed) |
|----------------|--------------------------------------|--------------------------------------|
| Student calls  | `#erasmus-calls-student-open`        | `#erasmus-calls-student-past`        |
| Teacher calls  | `#erasmus-calls-teacher-open`        | `#erasmus-calls-teacher-past`        |

- Open calls are ordered by closest deadline first.
- Past calls are ordered by most recent first.
- If a section has no calls, it shows the message `.erasmus-calls__empty`.

## 2. HTML structure

```
#erasmus-calls                      .erasmus-calls
  header                            .erasmus-calls__header
  #erasmus-calls-filters            .erasmus-calls__filters   (empty, for Viktor)
  #erasmus-calls-student            .erasmus-calls__section   data-audience="student"
    #erasmus-calls-student-open     .erasmus-calls__status    data-status="open"
      .erasmus-calls__list          (call cards)
      .erasmus-calls__empty
    #erasmus-calls-student-past     .erasmus-calls__status    data-status="past"
  #erasmus-calls-teacher            .erasmus-calls__section   data-audience="teacher"
    #erasmus-calls-teacher-open
    #erasmus-calls-teacher-past
```

## 3. Data of each call

- Post type: `erasmus_call`
- `erasmus_call_audience`: `student` or `teacher`
- `erasmus_call_deadline`: date in format `Y-m-d` (ex: `2027-02-15`). It is required, a call without deadline does not appear.

The rest of the fields (description, grants, programme, location...) are defined by Farhan in 1.5.

## 4. What each member uses

- **Viktor (1.3, 1.4)**: the filters go inside `#erasmus-calls-filters`. To filter, use `data-audience` on the sections and `data-status` on the open/past blocks and on each card. `calls.js` only loads on pages that have the shortcode.
- **Farhan (1.5, 1.6)**: the card title links to the individual call page (`get_permalink`).
- **Azan (1.7)**: create in `call-templates.php` the function
  `erasmus_calls_render_card( $post, $audience, $status )` that returns the HTML of one card.
  The card must have the class `erasmus-call-card` and the attributes `data-audience` and `data-status`.
  Until this function exists, `calls.php` shows a simple card (title + deadline).

## 5. To make it work

The main plugin file `Erasmus-opportunities.php` has to load the module:

```php
require_once plugin_dir_path( __FILE__ ) . 'modules/calls/calls.php';
```
