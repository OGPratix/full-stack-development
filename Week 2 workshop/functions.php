<?php
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function ($course) use ($level) {
        return $course["category"]["Level"] === $level;
    });
}

function getCourseSummaries($courses) {
    return array_map(function ($course) {
        return $course["title"] . " (" . $course["category"]["Length"] . ")";
    }, $courses);
}

function getTotalWeeks($courses) {
    return array_reduce($courses, function ($total, $course) {
        $length = (int) filter_var($course["category"]["Length"], FILTER_SANITIZE_NUMBER_INT);
        return $total + $length;
    }, 0);
}
