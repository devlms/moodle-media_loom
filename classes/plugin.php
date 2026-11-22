<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Loom player.
 *
 * @package    media_loom
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Turns loom.com/share/<id> and loom.com/embed/<id> links into Loom's embedded player.
 *
 * @package    media_loom
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class media_loom_plugin extends core_media_player_external {
    /**
     * The iframe for one video.
     *
     * @param moodle_url $url
     * @param string $name
     * @param int $width
     * @param int $height
     * @param array $options
     * @return string
     */
    protected function embed_external(moodle_url $url, $name, $width, $height, $options) {
        global $OUTPUT;
        self::pick_video_size($width, $height);
        $embedurl = new moodle_url('https://www.loom.com/embed/' . $this->matches[2]);
        return $OUTPUT->render_from_template('media_loom/embed', [
            'width' => $width,
            'height' => $height,
            'title' => $name,
            'embedurl' => $embedurl->out(false),
        ]);
    }

    /**
     * Share or embed links on loom.com (any subdomain-free host form), 32 hex character id.
     *
     * @return string
     */
    protected function get_regex() {
        return '~^https?://(?:www\.)?loom\.com/(share|embed)/([0-9a-f]{32})' . core_media_player_external::END_LINK_REGEX_PART;
    }

    /**
     * Cheap pre-check for the media filter.
     *
     * @return string[]
     */
    public function get_embeddable_markers() {
        return ['loom.com/'];
    }

    /**
     * Same band as the other external players.
     *
     * @return int
     */
    public function get_rank() {
        return 1005;
    }
}
