import { Query } from '@nestjs/cqrs';
import { User } from '../../model/user/user.entity';

export class GetAllUsersQuery extends Query<User[]> { }
