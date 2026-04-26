package com.example.udemi.data.repository

import com.example.udemi.data.remote.ApiService
import com.example.udemi.data.remote.dto.CourseDetailDto
import com.example.udemi.data.remote.dto.CourseListItemDto

class CourseRepository(
    private val api: ApiService
) {
    suspend fun getCourses(): Result<List<CourseListItemDto>> {
        return try {
            val response = api.getCourses()
            if (response.isSuccessful) {
                Result.success(response.body()?.courses.orEmpty())
            } else {
                Result.failure(Exception("No se pudieron cargar los cursos"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getCourseDetail(courseId: Long): Result<CourseDetailDto> {
        return try {
            val response = api.getCourseDetail(courseId)
            if (response.isSuccessful) {
                val course = response.body()?.course
                    ?: return Result.failure(Exception("Detalle vacío"))
                Result.success(course)
            } else {
                Result.failure(Exception("No se pudo cargar el detalle"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }
}