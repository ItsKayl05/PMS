import { createRouter, createWebHistory } from 'vue-router'
import ProjectsPage from 'pages/ProjectsPage.vue'
import ProjectDetail from 'pages/ProjectDetail.vue'
import TaskBoard from 'pages/TaskBoard.vue'
import TaskDetail from 'pages/TaskDetail.vue'
import MainLayout from 'layouts/MainLayout.vue'

const routes = [
  {
    path: '/',
    component: MainLayout,
    children: [
      {
        path: '',
        name: 'projects',
        component: ProjectsPage
      },
      {
        path: 'projects/:id',
        name: 'project-detail',
        component: ProjectDetail
      },
      {
        path: 'projects/:id/board',
        name: 'task-board',
        component: TaskBoard
      },
      {
        path: 'projects/:projectId/tasks/:taskId',
        name: 'task-detail',
        component: TaskDetail
      }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
