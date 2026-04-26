package com.example.udemi.data.remote.dto

data class StudentCourseDetailResponseDto(
    val course: StudentCourseDetailDto
)

data class StudentCourseDetailDto(
    val id: Long,
    val title: String,
    val slug: String = "",
    val description: String = "",
    val thumbnail: String? = null,
    val thumbnail_url: String? = null,
    val teacher: StudentTeacherDto? = null,
    val enrolled: Boolean = false,
    val enrollment_status: String? = null,
    val sections: List<StudentSectionDto> = emptyList(),
    val reviews: List<StudentReviewDto> = emptyList()
)

data class StudentTeacherDto(
    val id: Long? = null,
    val name: String = "Sin instructor",
    val email: String? = null,
    val specialty: String = "Especialidad no definida"
)

data class StudentSectionDto(
    val id: Long,
    val title: String,
    val sort_order: Int = 0,
    val lessons: List<StudentLessonSummaryDto> = emptyList()
)

data class StudentLessonSummaryDto(
    val id: Long,
    val title: String,
    val sort_order: Int = 0,
    val views_count: Int = 0,
    val is_unlocked: Boolean = false,
    val is_completed: Boolean = false
)

data class StudentReviewDto(
    val id: Long? = null,
    val rating: Int = 0,
    val comment: String = "",
    val user: String = "Alumno",
    val created_at: String? = null
)

data class StudentLessonResponseDto(
    val lesson: StudentLessonDto,
    val next_lesson: StudentNextLessonDto? = null
)

data class StudentLessonDto(
    val id: Long,
    val title: String,
    val video_url: String? = null,
    val content: String? = null,
    val views_count: Int = 0,
    val is_unlocked: Boolean = false,
    val is_completed: Boolean = false
)

data class StudentNextLessonDto(
    val id: Long,
    val title: String
)

data class CompleteLessonResponseDto(
    val message: String? = null,
    val next_lesson: StudentNextLessonDto? = null,
    val completed_course: Boolean = false,
    val certificate: StudentCertificateDto? = null
)

data class StudentCertificateResponseDto(
    val certificate: StudentCertificateDto
)

data class StudentCertificateDto(
    val id: Long? = null,
    val code: String = "Sin código",
    val issued_at: String = "Sin fecha",
    val course: String = "Curso completado",
    val file_path: String? = null,
    val file_url: String? = null
)

data class StudentCertificatesResponseDto(
    val certificates: List<StudentCertificateDto> = emptyList()
)

data class StudentEnrollmentsResponseDto(
    val enrollments: List<StudentEnrollmentDto> = emptyList()
)

data class StudentEnrollmentDto(
    val id: Long? = null,
    val status: String? = "active",
    val completed_at: String? = null,
    val course: StudentEnrollmentCourseDto = StudentEnrollmentCourseDto()
)

data class StudentEnrollmentCourseDto(
    val id: Long = 0,
    val title: String = "Curso sin nombre",
    val slug: String? = null,
    val teacher: String = "Sin instructor"
)

data class EnrollmentDataDto(
    val id: Long? = null,
    val status: String? = null,
    val course_id: Long? = null,
    val user_id: Long? = null
)

data class EnrollResponse(
    val message: String? = null,
    val enrollment: EnrollmentDataDto? = null
)

data class ReviewRequest(
    val rating: Int,
    val comment: String
)

data class ReviewResponse(
    val message: String? = null,
    val review: ReviewDataDto? = null
)

data class ReviewDataDto(
    val id: Long? = null,
    val rating: Int? = null,
    val comment: String? = null
)

/*
|--------------------------------------------------------------------------
| Alias de compatibilidad
|--------------------------------------------------------------------------
*/

typealias LessonResponse = StudentLessonResponseDto

typealias CompleteLessonResponse = CompleteLessonResponseDto

typealias CertificateResponse = StudentCertificateResponseDto

typealias StudentCertificatesResponse = StudentCertificatesResponseDto

typealias StudentCourseDetailResponse = StudentCourseDetailResponseDto

typealias StudentEnrollmentsResponse = StudentEnrollmentsResponseDto

typealias StudentCertificateItemDto = StudentCertificateDto