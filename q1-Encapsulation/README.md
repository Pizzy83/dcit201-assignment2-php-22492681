Student Record

Requires PHP 8.1 or later. Run with php index.php.

private and readonly

They control different things.

- private controls  access to a property. Only code inside the class can read or change it, and it can still change many times.
- readonly controls **how often it can be written**. It is set once and can never be changed afterwards, not even by the class itself.

Why $studentId is public readonly This because the ID is safe for other code to read, but it must never change after the record is created. public allows reading and readonly blocks changes, so no getter is needed.

Why $scores is private

The array must change when courses are added, so it cannot be readonly (a readonly array cannot have items added to it). Making it private means outside code has to use addScore(), which checks the course code, the score range and duplicates.
