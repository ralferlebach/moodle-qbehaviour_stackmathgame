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
 * Behaviour type information for the STACK Math Game behaviour.
 *
 * @package    qbehaviour_stackmathgame
 * @copyright  2026 Ralf Erlebach
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Behaviour type information for stackmathgame.
 */
class qbehaviour_stackmathgame_type extends question_behaviour_type {
    /**
     * Questionbehaviour is set to archetypal.
     *
     * @return bool
     */
    public function is_archetypal() {
        return true;
    }
    /**
     * Questions can finish during the attempt, matching adaptive STACK flows.
     *
     * @return bool
     */
    public function can_questions_finish_during_the_attempt(): bool {
        return true;
    }
}
