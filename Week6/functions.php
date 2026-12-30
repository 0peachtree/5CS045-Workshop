<?php
function formatDuration($weeks) {
	return (int) $weeks;
}

function getCoursesByLevel($courses, $level) {
	return array_filter(
		$courses,
		fn($course) => ($course['CourseLevel'] ?? '') === $level
	);
}

function getCourseSummaries($courses) {
	return array_map(
		fn($course) => ($course['CourseName'] ?? '').'('.($course['CourseLength'] ?? 0).')',
		$courses
	);
}

function getTotalWeeks($courses) {
	return array_reduce(
		$courses,
		fn($total, $course) => $total + formatDuration($course['CourseLength'] ?? 0),
		0
	);
}