# qbehaviour_stackmathgame

Question behaviour for the STACK Math Game, extending `qbehaviour_adaptivemultipart`. It keeps the
native adaptive controls in place and adds stable data attributes that `local_stackmathgame`'s
game runtime reads from.

## Requirements

* Moodle 4.5+
* `qtype_stack`, which in turn requires `qbehaviour_adaptivemultipart` and a working Maxima.

## Changes in 0.5.1

Three defects that between them made the game impossible to use at all:

1. **`is_archetypal()` was missing.** `question_behaviour_type::is_archetypal()` returns `false`
   by default, so `question_engine::get_archetypal_behaviours()` left this behaviour out of the
   quiz "Question behaviour" menu - a teacher could not select it - and
   `make_archetypal_behaviour()` threw as soon as a student started an attempt.

2. **`behaviour.php` included a core library.** `require_once($CFG->libdir . '/outputcomponents.php')`
   makes that file throw "This file should not be manually included by any component".
   `lib/setup.php` loads it on every request anyway, so the include was forbidden and pointless.
   While it was there, no attempt at a STACK question could be rendered.

3. **`renderer.php` did not exist.** Moodle asks for a renderer named after the behaviour whenever
   a question is displayed and fails with "Request for an unknown renderer
   qbehaviour_stackmathgame" when it is absent. The new class extends
   `qbehaviour_adaptivemultipart_renderer` unchanged: the game layer replaces the surrounding
   chrome from JavaScript and needs the native controls present to read input names and feedback
   from.

Also in this release: the file headers were completed to the Moodle boilerplate, the language
files were sorted alphabetically, and the redundant `MOODLE_INTERNAL` guard was dropped from
`behaviourtype.php`. The plugin now passes the Moodle CodeSniffer standard cleanly.

The version is set to `2026090211` to stay in lockstep with `local_stackmathgame`, which the
release gate checks on a tag.

## Verification

Checked in a Moodle 4.5 tree with `qtype_stack`, `qbehaviour_adaptivemultipart`,
`filter_shortcodes` and `local_stackmathgame` installed:

* `phpcs --standard=moodle` - clean.
* `local_stackmathgame` Behat suite - 21 of 25 scenarios pass. The four that do not need a working
  CAS to render a STACK input; in that environment STACK's own test suite fails 71 of 72 cases, so
  the remaining four are attributable to the missing Maxima connection rather than to this plugin.
