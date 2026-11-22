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

namespace media_loom;

use core_media_manager;

/**
 * Tests for the Loom player.
 *
 * @package    media_loom
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \media_loom_plugin
 */
final class player_test extends \advanced_testcase {
    /** @var string A Loom video id (32 hex characters). */
    public const ID = '0123456789abcdef0123456789abcdef';

    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        \core\plugininfo\media::set_enabled_plugins('loom');
    }

    public function test_share_link_becomes_a_player(): void {
        $manager = core_media_manager::instance();
        $options = [core_media_manager::OPTION_TRUSTED => true, core_media_manager::OPTION_BLOCK => true];
        $url = new \moodle_url('https://www.loom.com/share/' . self::ID . '?sid=abc');
        $this->assertTrue($manager->can_embed_url($url, $options));
        $html = $manager->embed_url($url, 'Week 1 & intro', 0, 0, $options);
        $this->assertStringContainsString('mediaplugin_loom', $html);
        $this->assertStringContainsString('src="https://www.loom.com/embed/' . self::ID . '"', $html);
        $this->assertStringContainsString('title="Week 1 &amp; intro"', $html);
    }

    public function test_link_in_text_is_embedded_by_the_media_filter(): void {
        $text = \html_writer::link('https://loom.com/share/' . self::ID, 'Watch the walkthrough');
        $html = format_text($text, FORMAT_HTML);
        $this->assertStringContainsString('https://www.loom.com/embed/' . self::ID, $html);
    }

    public function test_other_links_are_left_alone(): void {
        $manager = core_media_manager::instance();
        foreach (
            ['https://www.loom.com/share/short', 'https://www.loom.com/pricing', 'https://evil.com/share/' . self::ID,
                'https://www.loom.com.evil.com/share/' . self::ID] as $link
        ) {
            $this->assertFalse($manager->can_embed_url(new \moodle_url($link)), $link);
        }
    }
}
