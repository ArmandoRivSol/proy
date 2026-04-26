package com.example.udemi.data.remote.dto

data class TeacherDto(
    val id: Long? = null,
    val name: String? = null,
    val email: String? = null,
    val specialty: String? = null
)

data class CourseListItemDto(
    val id: Long,
    val title: String,
    val slug: String,
    val description: String,
    val thumbnail: String? = null,
    val thumbnail_url: String? = null,
    val teacher: TeacherDto? = null,
    val reviews_count: Int = 0,
    val enrollments_count: Int = 0,
    val average_rating: Double = 0.0,
    val created_at: String? = null
)

data class CoursesResponse(
    val courses: List<CourseListItemDto>
)

data class ReviewDto(
    val id: Long? = null,
    val rating: Int,
    val comment: String,
    val user: String? = null,
    val created_at: String? = null
)

data class LessonSummaryDto(
    val id: Long,
    val title: String,
    val sort_order: Int,
    val views_count: Int = 0,
    val is_unlocked: Boolean? = null,
    val is_completed: Boolean? = null
)

data class SectionDto(
    val id: Long,
    val title: String,
    val sort_order: Int,
    val lessons: List<LessonSummaryDto>
)

data class CourseDetailDto(
    val id: Long,
    val title: String,
    val slug: String,
    val description: String,
    val thumbnail: String? = null,
    val thumbnail_url: String? = null,
    val teacher: TeacherDto? = null,
    val reviews_count: Int = 0,
    val enrollments_count: Int = 0,
    val average_rating: Double = 0.0,
    val sections: List<SectionDto> = emptyList(),
    val reviews: List<ReviewDto> = emptyList(),
    val enrolled: Boolean? = null,
    val enrollment_status: String? = null
)

data class CourseDetailResponse(
    val course: CourseDetailDto
)