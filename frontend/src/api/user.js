import { http, config } from './config'

const fetchUserPermissions = (data) => http.post('/user/permissions', data)
const fetchUserRoles = (data) => http.post('/user/roles', data)
