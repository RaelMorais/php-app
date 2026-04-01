

Table roles {
  id int [pk]
  name varchar [unique] // admin, agent, user
  level int [note: "admin=3, agent=2, user=1"]
}


Table users {
  id uuid [pk]
  name varchar
  email varchar [unique]
  password varchar [note: "nullable para SSO"]

  role_id int

  provider varchar
  provider_id varchar

  is_active boolean [default: true]

  created_at timestamp
  updated_at timestamp
}


Table tickets {
  id uuid [pk]

  parent_ticket_id uuid [note: "subticket"]

  title varchar
  description text
  
  status varchar [note: "open, pending, in_progress, resolved, closed"]
  priority varchar [note: "low, medium, high, urgent"]

  area varchar [note: "Direção / Secretaria"]
  user_id uuid [note: "cliente"]
  assigned_to uuid [note: "atendente"]

  created_at timestamp
  updated_at timestamp
}


Table ticket_messages {
  id uuid [pk]
  ticket_id uuid
  user_id uuid

  message text

  created_at timestamp
}


Table ticket_attachments {
  id uuid [pk]
  ticket_id uuid
  message_id uuid

  file_path varchar

  created_at timestamp
}


Table ticket_logs {
  id uuid [pk]

  ticket_id uuid
  performed_by uuid

  action varchar [note: "created, updated, assigned, status_changed, message_added"]

  snapshot jsonb [note: "estado completo do ticket"]
  changes jsonb [note: "diff das alterações"]

  metadata jsonb [note: "ip, user_agent, contexto extra"]

  created_at timestamp

  indexes {
    ticket_id
    performed_by
    action
  }
}



Table password_resets {
  email varchar
  token varchar
  created_at timestamp
}


Ref: users.role_id > roles.id

Ref: tickets.user_id > users.id
Ref: tickets.assigned_to > users.id
Ref: tickets.parent_ticket_id > tickets.id

Ref: ticket_messages.ticket_id > tickets.id
Ref: ticket_messages.user_id > users.id

Ref: ticket_attachments.ticket_id > tickets.id
Ref: ticket_attachments.message_id > ticket_messages.id

Ref: ticket_logs.ticket_id > tickets.id
Ref: ticket_logs.performed_by > users.id



| Módulo             | Requisito          | Ator             | Descrição                                                                                                                         | Prioridade |
| ------------------ | ------------------ | ---------------- | --------------------------------------------------------------------------------------------------------------------------------- | ---------- |
| Autenticação       | Cadastro           | User             | Usuário pode se cadastrar usando email/senha ou SSO (Google/Microsoft).                                                           | Alta       |
| Autenticação       | Login JWT          | User             | Usuário faz login na API usando JWT.                                                                                              | Alta       |
| Autenticação       | Reset de senha     | User             | Usuário pode gerar token para reset de senha (`password_resets`).                                                                 | Média      |
| Roles              | Controle de acesso | Admin            | Admins podem criar/editar agentes e outros admins.                                                                                | Alta       |
| Roles              | Hierarquia         | User/Agent/Admin | Hierarquia de roles: User(1), Agent(2), Admin(3). Controla permissões de atribuição e edição.                                     | Alta       |
| Tickets            | Criar ticket       | User             | Usuário cria ticket com título, descrição, prioridade e área (`Direção` ou `Secretaria`).                                         | Alta       |
| Tickets            | Subticket          | User/Agent/Admin | Pode criar subtickets ligados a um ticket principal (`parent_ticket_id`).                                                         | Média      |
| Tickets            | Atribuição         | Agent/Admin      | Pode atribuir ticket a si mesmo ou outro agente/admin.                                                                            | Alta       |
| Tickets            | Atualização        | Agent/Admin      | Pode atualizar status (`open`, `pending`, `in_progress`, `resolved`, `closed`) e prioridade.                                      | Alta       |
| Tickets            | Visualização       | User/Agent/Admin | Usuário vê apenas seus tickets; agentes/admins veem todos tickets, com filtros por status e area.                                 | Alta       |
| Tickets            | Board              | User/Agent/Admin | Tickets exibidos em board com colunas: Não atribuído, Atribuído a mim, Atribuído a outro, Resolvido.                              | Média      |
| Ticket Messages    | Adicionar mensagem | User/Agent/Admin | Adicionar mensagens a tickets; mensagens podem ser internas (`is_internal=true`) visíveis só para agentes/admins.                 | Alta       |
| Ticket Attachments | Anexar arquivo     | User/Agent/Admin | Permitir anexar múltiplos arquivos a mensagens de ticket.                                                                         | Média      |
| Ticket Logs        | Auditoria          | Agent/Admin      | Todas alterações em tickets (status, atribuição, mensagens, subtickets) geram log com snapshot, diff e metadata (IP, user-agent). | Alta       |
| Visibilidade       | Controle           | User/Agent/Admin | Usuário vê apenas seus tickets e mensagens visíveis; mensagens internas e logs só para agentes/admins.                            | Alta       |
| Relatórios         | Estatísticas       | Agent/Admin      | Relatórios de tickets por área, status, prioridade, agente e tempo de resposta.                                                   | Baixa      |
| Segurança          | SSO                | User             | Suporte a login via SSO com `provider` e `provider_id`.                                                                           | Média      |
| Segurança          | Status do usuário  | Admin            | Usuário ativo (`is_active=true`) pode acessar; inativo não.                                                                       | Alta       |
