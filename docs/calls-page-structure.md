# Calls page structure (Task 1.1 - Axel)

The calls page uses the shortcode `[erasmus_calls]` (modules/calls/calls.php).
It has two sections, student calls and teacher calls, and each one is split in open and past calls.

| Section        | Open calls                     | Past calls                     |
|----------------|--------------------------------|--------------------------------|
| Student calls  | `#erasmus-calls-student-open`  | `#erasmus-calls-student-past`  |
| Teacher calls  | `#erasmus-calls-teacher-open`  | `#erasmus-calls-teacher-past`  |

## HTML structure

```
#erasmus-calls                    .erasmus-calls
  #erasmus-calls-student          .erasmus-calls__section   data-audience="student"
    #erasmus-calls-student-open   .erasmus-calls__status    data-status="open"
      .erasmus-calls__list        (the calls go here)
    #erasmus-calls-student-past   .erasmus-calls__status    data-status="past"
      .erasmus-calls__list
  #erasmus-calls-teacher          .erasmus-calls__section   data-audience="teacher"
    #erasmus-calls-teacher-open   .erasmus-calls__status    data-status="open"
      .erasmus-calls__list
    #erasmus-calls-teacher-past   .erasmus-calls__status    data-status="past"
      .erasmus-calls__list
```

## For members 2, 3 and 4

- The filters (Viktor) can use `data-audience` and `data-status`.
- The calls (Farhan, Azan) go inside each `.erasmus-calls__list`.

**How open and past calls are separated**

- Open calls: the application deadline is today or later.
- Past calls: the application deadline has already passed.

**Information visitors need to see on each call card**

- Call title.
- Destination.
- Who it is for (student or teacher).
- Number of available grants.
- Application deadline.
- Status (open or past).
- Link to the individual call page.
