<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Renderer for the STACK Math Game question behaviour.
 *
 * @package    qbehaviour_stackmathgame
 * @copyright  2026 Ralf Erlebach
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/behaviour/adaptivemultipart/renderer.php');

/**
 * Renders the controls and feedback for the STACK Math Game behaviour.
 *
 * Moodle asks for a renderer named after the behaviour whenever a question is displayed, and
 * throws "Request for an unknown renderer qbehaviour_stackmathgame" when the class is absent -
 * so without this file no attempt at a STACK question can be rendered at all.
 *
 * The behaviour deliberately keeps the adaptive multipart presentation: the game layer replaces
 * the surrounding chrome from JavaScript, and it needs the native controls to still be there to
 * read the input names and the feedback from.
 *
 * @package    qbehaviour_stackmathgame
 * @copyright  2026 Ralf Erlebach
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qbehaviour_stackmathgame_renderer extends qbehaviour_adaptivemultipart_renderer {
}
