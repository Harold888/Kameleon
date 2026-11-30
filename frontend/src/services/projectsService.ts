import type {
  Paginated,
  ProjectFilters,
  ProjectPayload,
  Resource,
} from "@/types/api";
import type { Project } from "@/types/models";
import { http } from "./http";

export const projectsService = {
  async list(filters: ProjectFilters = {}): Promise<Paginated<Project>> {
    const { data } = await http.get<Paginated<Project>>("/projects", {
      params: filters,
    });
    return data;
  },

  async create(payload: ProjectPayload): Promise<Project> {
    const { data } = await http.post<Resource<Project>>("/projects", payload);
    return data.data;
  },

  async update(id: number, payload: Partial<ProjectPayload>): Promise<Project> {
    const { data } = await http.patch<Resource<Project>>(
      `/projects/${id}`,
      payload,
    );
    return data.data;
  },

  async remove(id: number): Promise<void> {
    await http.delete(`/projects/${id}`);
  },

  async get(id: number): Promise<Project> {
    const { data } = await http.get<Resource<Project>>(`/projects/${id}`);
    return data.data;
  },
};
